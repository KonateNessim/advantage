<?php

namespace App\Controller;

use App\Controller\Config\ApiInterface;
use App\Entity\Partenaire;
use App\Repository\PartenaireRepository;
use App\Service\Utils;
use Symfony\Component\Routing\Annotation\Route;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[Route('/api/partenaire')]
#[OA\Tag(name: 'partenaire')]
class PartenaireController extends ApiInterface
{

    #[Route('/', methods: ['GET'])]
    /**
     * Retourne la liste des partenaires.
     * 
     */
    #[OA\Response(
        response: 200,
        description: 'Returns the rewards of an user',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: new Model(type: Partenaire::class, groups: ['full']))
        )
    )]
    public function index(PartenaireRepository $partenaireRepository): Response
    {
        try {

            $partenaires = $partenaireRepository->findAll();

            $response =  $this->responseData($partenaires, 'group_partenaire', ['Content-Type' => 'application/json']);
        } catch (\Exception $exception) {
            $this->setMessage("");
            $response = $this->response('[]');
        }
        return $response;
    }

    #[Route('/get/one/{id}', methods: ['GET'])]
    /**
     * Affiche un(e) partenaire en offrant un identifiant.
     */
    #[OA\Response(
        response: 200,
        description: 'Affiche un(e) partenaire en offrant un identifiant',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: new Model(type: Partenaire::class, groups: ['full']))
        )
    )]
    public function getOne(?Partenaire $partenaire)
    {
        try {
            if ($partenaire) {

                $response =  $this->responseData($partenaire, 'group_partenaire', ['Content-Type' => 'application/json']);
            } else {
                $this->setMessage('Cette ressource est inexistante');
                $this->setStatusCode(300);
                $response = $this->response($partenaire);
            }
        } catch (\Exception $exception) {
            $this->setMessage($exception->getMessage());
            $response = $this->response('[]');
        }
        return $response;
    }



    #[Route('/create',  methods: ['POST'])]
    /**
     * Crée une nouvelle partenaire avec les mesures associées.
     */
    #[OA\Post(
        summary: "Création d'une partenaire",
        description: "Permet de créer une nouvelle partenaire avec les informations du client, les mesures et les lignes de mesures associées.",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    properties: [
                        new OA\Property(property: "nomEnseigne", type: "string", description: "Nom commercial ou enseigne du partenaire"),
                        new OA\Property(property: "raisonSociale", type: "string", description: "Raison sociale de l’entreprise"),
                        new OA\Property(property: "logo", type: "string", format: "binary", description: "Logo du partenaire"),
                        new OA\Property(property: "descriptionActivite", type: "string", description: "Description de l’activité du partenaire"),
                        new OA\Property(property: "adresse", type: "string", description: "Adresse du partenaire"),
                        new OA\Property(property: "siteWeb", type: "string", description: "Site web du partenaire"),
                        new OA\Property(property: "faceBook", type: "string", description: "Page Facebook du partenaire"),
                        new OA\Property(property: "instagram", type: "string", description: "Compte Instagram du partenaire"),
                        new OA\Property(property: "horaires", type: "string", description: "Horaires d’ouverture"),
                        new OA\Property(property: "nomResponsable", type: "string", description: "Nom du responsable"),
                        new OA\Property(property: "emailResponsable", type: "string", format: "email", description: "Email du responsable"),
                        new OA\Property(property: "telResponsable", type: "string", description: "Téléphone du responsable"),
                        new OA\Property(property: "fonction", type: "string", description: "Fonction du responsable"),
                        new OA\Property(property: "nom", type: "string", description: "Nom du client (si nouveau client)"),


                    ],
                    required: ["montantTotal"]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Partenaire créée avec succès"),
            new OA\Response(response: 400, description: "Données invalides"),
            new OA\Response(response: 401, description: "Non autorisé")
        ]
    )]
    public function create(Request $request, Utils $utils, PartenaireRepository $partenaireRepository): Response
    {
        $data = json_decode($request->getContent(), true);

        $names = 'document_' . '01';
        $filePrefix  = str_slug($names);
        $filePath = $this->getUploadDir(self::UPLOAD_PATH, true);

        $uploadedFile = $request->files->get('logo');

        $partenaire = new Partenaire();
        $partenaire->setNomEnseigne($request->request->get('nomEnseigne'));
        $partenaire->setRaisonSociale($request->request->get('raisonSociale'));
        $partenaire->setDescriptionActivite($request->request->get('descriptionActivite'));
        $partenaire->setAdresse($request->request->get('adresse'));
        $partenaire->setSiteWeb($request->request->get('siteWeb'));
        $partenaire->setFaceBook($request->request->get('faceBook'));
        $partenaire->setInstagram($request->request->get('instagram'));
        $partenaire->setHoraires($request->request->get('horaires'));
        $partenaire->setNomResponsable($request->request->get('nomResponsable'));
        $partenaire->setEmailResponsable($request->request->get('emailResponsable'));
        $partenaire->setTelResponsable($request->request->get('telResponsable'));
        $partenaire->setFonction($request->request->get('fonction'));
        $partenaire->setNom($request->request->get('nom'));
        $partenaire->setCreatedAt(new \DateTime());


        if ($uploadedFile) {
            if ($fichier = $utils->sauvegardeFichier($filePath, $filePrefix, $uploadedFile, self::UPLOAD_PATH)) {
                $partenaire->setLogo($fichier);
            }
        }

        $errorResponse = $this->errorResponse($partenaire);


        if ($errorResponse !== null) {
            return $errorResponse;
        } else {

            $partenaireRepository->add($partenaire, true);
        }

        return $this->responseData($partenaire, 'group_partenaire', ['Content-Type' => 'application/json']);
    }



    #[Route('/update/{id}', methods: ['PUT'])]
    /**
     * Met à jour un partenaire existant avec les informations fournies.
     */
    #[OA\Put(
        summary: "Mise à jour d'un partenaire",
        description: "Permet de mettre à jour un partenaire existant avec ses informations et éventuellement son logo.",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    properties: [
                        new OA\Property(property: "nomEnseigne", type: "string", description: "Nom commercial ou enseigne du partenaire"),
                        new OA\Property(property: "raisonSociale", type: "string", description: "Raison sociale de l’entreprise"),
                        new OA\Property(property: "logo", type: "string", format: "binary", description: "Logo du partenaire"),
                        new OA\Property(property: "descriptionActivite", type: "string", description: "Description de l’activité du partenaire"),
                        new OA\Property(property: "adresse", type: "string", description: "Adresse du partenaire"),
                        new OA\Property(property: "siteWeb", type: "string", description: "Site web du partenaire"),
                        new OA\Property(property: "faceBook", type: "string", description: "Page Facebook du partenaire"),
                        new OA\Property(property: "instagram", type: "string", description: "Compte Instagram du partenaire"),
                        new OA\Property(property: "horaires", type: "string", description: "Horaires d’ouverture"),
                        new OA\Property(property: "nomResponsable", type: "string", description: "Nom du responsable"),
                        new OA\Property(property: "emailResponsable", type: "string", format: "email", description: "Email du responsable"),
                        new OA\Property(property: "telResponsable", type: "string", description: "Téléphone du responsable"),
                        new OA\Property(property: "fonction", type: "string", description: "Fonction du responsable"),
                        new OA\Property(property: "nom", type: "string", description: "Nom du client (si nouveau client)"),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Partenaire mis à jour avec succès"),
            new OA\Response(response: 400, description: "Données invalides"),
            new OA\Response(response: 401, description: "Non autorisé"),
            new OA\Response(response: 404, description: "Partenaire non trouvé")
        ]
    )]
    public function update(
        Partenaire $partenaire,
        Request $request,
        Utils $utils,
        PartenaireRepository $partenaireRepository
    ): Response {


        if (!$partenaire) {
            return $this->json(["error" => "Partenaire non trouvé"], 404);
        }

        $names = 'document_' . '01';
        $filePrefix  = str_slug($names);
        $filePath = $this->getUploadDir(self::UPLOAD_PATH, true);

        $uploadedFile = $request->files->get('logo');

        $partenaire->setNomEnseigne($request->request->get('nomEnseigne', $partenaire->getNomEnseigne()));
        $partenaire->setRaisonSociale($request->request->get('raisonSociale', $partenaire->getRaisonSociale()));
        $partenaire->setDescriptionActivite($request->request->get('descriptionActivite', $partenaire->getDescriptionActivite()));
        $partenaire->setAdresse($request->request->get('adresse', $partenaire->getAdresse()));
        $partenaire->setSiteWeb($request->request->get('siteWeb', $partenaire->getSiteWeb()));
        $partenaire->setFaceBook($request->request->get('faceBook', $partenaire->getFaceBook()));
        $partenaire->setInstagram($request->request->get('instagram', $partenaire->getInstagram()));
        $partenaire->setHoraires($request->request->get('horaires', $partenaire->getHoraires()));
        $partenaire->setNomResponsable($request->request->get('nomResponsable', $partenaire->getNomResponsable()));
        $partenaire->setEmailResponsable($request->request->get('emailResponsable', $partenaire->getEmailResponsable()));
        $partenaire->setTelResponsable($request->request->get('telResponsable', $partenaire->getTelResponsable()));
        $partenaire->setFonction($request->request->get('fonction', $partenaire->getFonction()));
        $partenaire->setNom($request->request->get('nom', $partenaire->getNom()));
        $partenaire->setUpdatedAt(new \DateTime());

        if ($uploadedFile) {
            if ($fichier = $utils->sauvegardeFichier($filePath, $filePrefix, $uploadedFile, self::UPLOAD_PATH)) {
                $partenaire->setLogo($fichier);
            }
        }

        $errorResponse = $this->errorResponse($partenaire);
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $partenaireRepository->add($partenaire, true);

        return $this->responseData($partenaire, 'group_partenaire', ['Content-Type' => 'application/json']);
    }

    #[Route('/delete/{id}',  methods: ['DELETE'])]
    /**
     * permet de supprimer un(e) partenaire.
     */
    #[OA\Response(
        response: 200,
        description: 'permet de supprimer un(e) partenaire',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: new Model(type: Partenaire::class, groups: ['full']))
        )
    )]
    public function delete(Request $request, Partenaire $partenaire, PartenaireRepository $villeRepository): Response
    {
        try {

            if ($partenaire != null) {

                $villeRepository->remove($partenaire, true);

                $this->setMessage("Operation effectuées avec success");
                $response = $this->response($partenaire);
            } else {
                $this->setMessage("Cette ressource est inexistante");
                $this->setStatusCode(300);
                $response = $this->response('[]');
            }
        } catch (\Exception $exception) {
            $this->setMessage("");
            $response = $this->response('[]');
        }
        return $response;
    }
}

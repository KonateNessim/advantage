<?php

namespace App\Controller;

use App\Controller\Config\ApiInterface;
use App\Entity\Avantage;
use App\Entity\Partenaire;
use App\Repository\AvantageRepository;
use App\Repository\PartenaireRepository;
use App\Service\Utils;
use DateTime;
use Symfony\Component\Routing\Annotation\Route;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[Route('/api/avantage')]
#[OA\Tag(name: 'avantage')]
class AvantageController extends ApiInterface
{

    #[Route('/', methods: ['GET'])]
    /**
     * Retourne la liste des avantages.
     * 
     */
    #[OA\Response(
        response: 200,
        description: 'Returns the rewards of an user',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: new Model(type: Avantage::class, groups: ['full']))
        )
    )]
    public function index(AvantageRepository $avantageRepository): Response
    {
        try {

            $avantages = $avantageRepository->findAll();

            $response =  $this->responseData($avantages, 'group_avantage', ['Content-Type' => 'application/json']);
        } catch (\Exception $exception) {
            $this->setMessage("");
            $response = $this->response('[]');
        }
        return $response;
    }
    #[Route('/{partenaireId}', methods: ['GET'])]
    /**
     * Retourne la liste des avantages d'un partenaire.
     * 
     */
    #[OA\Response(
        response: 200,
        description: 'Returns the rewards of an user',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: new Model(type: Avantage::class, groups: ['full']))
        )
    )]
    public function partenaireAdvantages(AvantageRepository $avantageRepository, $partenaireId): Response
    {
        try {

            $avantages = $avantageRepository->findBy(['partenaire' => $partenaireId]);

            $response =  $this->responseData($avantages, 'group_avantage', ['Content-Type' => 'application/json']);
        } catch (\Exception $exception) {
            $this->setMessage("");
            $response = $this->response('[]');
        }
        return $response;
    }
    #[Route('/actifs/{partenaireId}', methods: ['GET'])]
    /**
     * Retourne la liste des avantages actifs d'un partenaire.
     * 
     */
    #[OA\Response(
        response: 200,
        description: 'Returns the rewards of an user',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: new Model(type: Avantage::class, groups: ['full']))
        )
    )]
    public function partenaireAdvantagesActifs(AvantageRepository $avantageRepository, $partenaireId): Response
    {
        try {

            $avantages = $avantageRepository->findBy(['partenaire' => $partenaireId, 'etat' => 'actif']);

            $response =  $this->responseData($avantages, 'group_avantage', ['Content-Type' => 'application/json']);
        } catch (\Exception $exception) {
            $this->setMessage("");
            $response = $this->response('[]');
        }
        return $response;
    }

    #[Route('/get/one/{id}', methods: ['GET'])]
    /**
     * Affiche un(e) avantage en offrant un identifiant.
     */
    #[OA\Response(
        response: 200,
        description: 'Affiche un(e) avantage en offrant un identifiant',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: new Model(type: Avantage::class, groups: ['full']))
        )
    )]
    public function getOne(?Avantage $avantage)
    {
        try {
            if ($avantage) {

                $response =  $this->responseData($avantage, 'group_avantage', ['Content-Type' => 'application/json']);
            } else {
                $this->setMessage('Cette ressource est inexistante');
                $this->setStatusCode(300);
                $response = $this->response($avantage);
            }
        } catch (\Exception $exception) {
            $this->setMessage($exception->getMessage());
            $response = $this->response('[]');
        }
        return $response;
    }



    #[Route('/create', methods: ['POST'])]
    /**
     * Crée une nouvelle avantage avec les mesures associées.
     */
    #[OA\Post(
        summary: "Création d'un avantage",
        description: "Permet de créer un nouvel avantage avec les informations du client, les mesures et les lignes de mesures associées.",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(property: "partenaire", type: "integer", description: "ID du partenaire"),
                        new OA\Property(property: "dateDebut", type: "string", format: "date", description: "Date de début de l’avantage"),
                        new OA\Property(property: "dateFin", type: "string", format: "date", description: "Date de fin de l’avantage"),
                        new OA\Property(property: "pourcentage", type: "number", format: "float", description: "Pourcentage de réduction"),
                        new OA\Property(property: "libelle", type: "string", description: "Libellé de l’avantage"),
                        new OA\Property(property: "etat", type: "string", description: "État de l’avantage")
                    ],
                    required: ["partenaire", "dateDebut", "dateFin", "pourcentage", "libelle", "etat"]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Avantage créé avec succès"),
            new OA\Response(response: 400, description: "Données invalides"),
            new OA\Response(response: 401, description: "Non autorisé")
        ]
    )]
    public function create(
        Request $request,
        PartenaireRepository $partenaireRepository,
        Utils $utils,
        AvantageRepository $avantageRepository
    ): Response {
        $data = json_decode($request->getContent(), true);

        $avantage = new Avantage();
        $avantage->setLibelle($data['libelle']);
        $avantage->setPartenaire($partenaireRepository->find($data['partenaire']));
        $avantage->setDateDebut(new \DateTime($data['dateDebut']));
        $avantage->setDateFin(new \DateTime($data['dateFin']));
        $avantage->setPourcentage($data['pourcentage']);
        $avantage->setEtat($data['etat']);
        $avantage->setCreatedAt(new \DateTime()); // <-- attention ici c'était `getCreatedAt` au lieu de `setCreatedAt`

        $errorResponse = $this->errorResponse($avantage);

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $avantageRepository->add($avantage, true);

        return $this->responseData($avantage, 'group_avantage', ['Content-Type' => 'application/json']);
    }


    #[Route('/partenaire/{id}/avantages', methods: ['POST'])]
    /**
     * Crée une collection d’avantages pour un partenaire.
     */
    #[OA\Post(
        summary: "Création multiple d’avantages pour un partenaire",
        description: "Permet de créer plusieurs avantages d’un seul coup et de les associer au partenaire indiqué.",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(
                            property: "avantages",
                            type: "array",
                            description: "Liste des avantages à créer",
                            items: new OA\Items(
                                type: "object",
                                properties: [
                                    new OA\Property(property: "libelle", type: "string", description: "Libellé de l’avantage"),
                                    new OA\Property(property: "dateDebut", type: "string", format: "date", description: "Date de début (YYYY-MM-DD)"),
                                    new OA\Property(property: "dateFin", type: "string", format: "date", description: "Date de fin (YYYY-MM-DD)"),
                                    new OA\Property(property: "pourcentage", type: "number", format: "float", description: "Pourcentage de réduction"),
                                    new OA\Property(property: "etat", type: "string", description: "État (actif/inactif)")
                                ],

                            )
                        )
                    ],
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Avantages créés avec succès"),
            new OA\Response(response: 400, description: "Données invalides"),
            new OA\Response(response: 401, description: "Non autorisé"),
            new OA\Response(response: 404, description: "Partenaire non trouvé")
        ]
    )]
    #[OA\Tag(name: 'avantage')]
    public function createCollection(
        Partenaire $partenaire,
        Request $request,
        PartenaireRepository $partenaireRepository,
        AvantageRepository $avantageRepository
    ): Response {
        $data = json_decode($request->getContent(), true);


        if (!isset($data['avantages']) || !is_array($data['avantages'])) {
            return $this->json(["message" => "Le champ 'avantages' doit être un tableau"], 400);
        }

        $created = [];

        foreach ($data['avantages'] as $avantageData) {
            try {
                $avantage = new Avantage();
                $avantage->setLibelle($avantageData['libelle'] ?? null);
                $avantage->setDateDebut(new \DateTime($avantageData['dateDebut']));
                $avantage->setDateFin(new \DateTime($avantageData['dateFin']));
                $avantage->setPourcentage($avantageData['pourcentage'] ?? 0);
                $avantage->setEtat($avantageData['etat'] ?? 'inactif');
                $avantage->setPartenaire($partenaire);
                $avantage->setCreatedAt(new DateTime());
                $avantageRepository->add($avantage, false);

                $created[] = $avantage;
            } catch (\Throwable $e) {
                continue;
            }
        }

        return $this->responseData($created, 'group_avantage', ['Content-Type' => 'application/json']);
    }




    #[Route('/update/{id}', methods: ['PUT'])]
    /**
     * Met à jour un avantage existant.
     */
    #[OA\Put(
        summary: "Mise à jour d'un avantage",
        description: "Permet de modifier un avantage existant avec ses informations.",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(property: "libelle", type: "string", description: "Libellé de l’avantage"),
                        new OA\Property(property: "dateDebut", type: "string", format: "date", description: "Date de début de l’avantage (YYYY-MM-DD)"),
                        new OA\Property(property: "dateFin", type: "string", format: "date", description: "Date de fin de l’avantage (YYYY-MM-DD)"),
                        new OA\Property(property: "pourcentage", type: "number", format: "float", description: "Pourcentage de réduction"),
                        new OA\Property(property: "etat", type: "string", description: "État de l’avantage (actif/inactif)"),
                        new OA\Property(property: "partenaire", type: "integer", description: "ID du partenaire associé")
                    ],

                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Avantage mis à jour avec succès"),
            new OA\Response(response: 400, description: "Données invalides"),
            new OA\Response(response: 401, description: "Non autorisé"),
            new OA\Response(response: 404, description: "Avantage non trouvé")
        ]
    )]
    #[OA\Tag(name: 'avantage')]
    public function update(
        Avantage $avantage,
        Request $request,
        AvantageRepository $avantageRepository,
        PartenaireRepository $partenaireRepository
    ): Response {
        $data = json_decode($request->getContent(), true);

        if (!$avantage) {
            return $this->json(["message" => "Avantage non trouvé"], 404);
        }

        if (isset($data['libelle'])) {
            $avantage->setLibelle($data['libelle']);
        }
        if (isset($data['dateDebut'])) {
            $avantage->setDateDebut(new \DateTime($data['dateDebut']));
        }
        if (isset($data['dateFin'])) {
            $avantage->setDateFin(new \DateTime($data['dateFin']));
        }
        if (isset($data['pourcentage'])) {
            $avantage->setPourcentage($data['pourcentage']);
        }
        if (isset($data['etat'])) {
            $avantage->setEtat($data['etat']);
        }
        if (isset($data['partenaire'])) {

            $avantage->setPartenaire($partenaireRepository->find($data['partenaire']));
        }

        $errorResponse = $this->errorResponse($avantage);
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $avantageRepository->add($avantage, true);

        return $this->responseData($avantage, 'group_avantage', ['Content-Type' => 'application/json']);
    }


    #[Route('/partenaire/{id}/avantages', methods: ['PUT'])]
    /**
     * Met à jour une collection d’avantages d’un partenaire.
     */
    #[OA\Put(
        summary: "Mise à jour multiple d’avantages pour un partenaire",
        description: "Permet de modifier plusieurs avantages liés à un partenaire en une seule requête.",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(
                            property: "avantages",
                            type: "array",
                            description: "Liste des avantages à mettre à jour",
                            items: new OA\Items(
                                type: "object",
                                properties: [
                                    new OA\Property(property: "id", type: "integer", description: "ID de l’avantage à mettre à jour"),
                                    new OA\Property(property: "libelle", type: "string", description: "Libellé de l’avantage"),
                                    new OA\Property(property: "dateDebut", type: "string", format: "date", description: "Date de début (YYYY-MM-DD)"),
                                    new OA\Property(property: "dateFin", type: "string", format: "date", description: "Date de fin (YYYY-MM-DD)"),
                                    new OA\Property(property: "pourcentage", type: "number", format: "float", description: "Pourcentage de réduction"),
                                    new OA\Property(property: "etat", type: "string", description: "État (actif/inactif)")
                                ],

                            )
                        )
                    ],

                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Avantages mis à jour avec succès"),
            new OA\Response(response: 400, description: "Données invalides"),
            new OA\Response(response: 401, description: "Non autorisé"),
            new OA\Response(response: 404, description: "Partenaire ou avantage non trouvé")
        ]
    )]
    #[OA\Tag(name: 'avantage')]
    public function updateCollection(
        Request $request,
        Partenaire $partenaire,
        AvantageRepository $avantageRepository
    ): Response {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['avantages']) || !is_array($data['avantages'])) {
            return $this->json(["message" => "Le champ 'avantages' doit être un tableau"], 400);
        }

        $updated = [];
        $notFound = [];

        foreach ($data['avantages'] as $avantageData) {
            if (!isset($avantageData['id'])) {
                continue;
            }

            $avantage = $avantageRepository->find($avantageData['id']);
            if (!$avantage || $avantage->getPartenaire()->getId() !== $partenaire->getId()) {
                $notFound[] = $avantageData['id'];
                continue;
            }

            if (isset($avantageData['libelle'])) {
                $avantage->setLibelle($avantageData['libelle']);
            }
            if (isset($avantageData['dateDebut'])) {
                $avantage->setDateDebut(new \DateTime($avantageData['dateDebut']));
            }
            if (isset($avantageData['dateFin'])) {
                $avantage->setDateFin(new \DateTime($avantageData['dateFin']));
            }
            if (isset($avantageData['pourcentage'])) {
                $avantage->setPourcentage($avantageData['pourcentage']);
            }
            if (isset($avantageData['etat'])) {
                $avantage->setEtat($avantageData['etat']);
            }
            $avantage->setUpdatedAt(new DateTime());

            $avantageRepository->add($avantage, false);
            $updated[] = $avantage;
        }

        return $this->responseData($updated, 'group_avantage', ['Content-Type' => 'application/json']);
    }


    #[Route('/delete/{id}',  methods: ['DELETE'])]
    /**
     * permet de supprimer un(e) avantage.
     */
    #[OA\Response(
        response: 200,
        description: 'permet de supprimer un(e) avantage',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: new Model(type: Avantage::class, groups: ['full']))
        )
    )]
    public function delete(Request $request, Avantage $avantage, AvantageRepository $villeRepository): Response
    {
        try {

            if ($avantage != null) {

                $villeRepository->remove($avantage, true);

                $this->setMessage("Operation effectuées avec success");
                $response = $this->response($avantage);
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

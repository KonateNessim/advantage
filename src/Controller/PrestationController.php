<?php

namespace App\Controller;

use App\Controller\Config\ApiInterface;
use App\Entity\Prestation;
use App\Repository\AvantageRepository;
use App\Repository\PrestationRepository;
use App\Service\Utils;
use DateTime;
use Symfony\Component\Routing\Annotation\Route;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[Route('/api/prestation')]
#[OA\Tag(name: 'prestation')]
class PrestationController extends ApiInterface
{

    #[Route('/', methods: ['GET'])]
    /**
     * Retourne la liste des prestations.
     * 
     */
    #[OA\Response(
        response: 200,
        description: 'Returns the rewards of an user',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: new Model(type: Prestation::class, groups: ['full']))
        )
    )]
    public function index(PrestationRepository $prestationRepository): Response
    {
        try {

            $prestations = $prestationRepository->findAll();

            $response =  $this->responseData($prestations, 'group_prestation', ['Content-Type' => 'application/json']);
        } catch (\Exception $exception) {
            $this->setMessage("");
            $response = $this->response('[]');
        }
        return $response;
    }

    #[Route('/get/one/{id}', methods: ['GET'])]
    /**
     * Affiche un(e) prestation en offrant un identifiant.
     */
    #[OA\Response(
        response: 200,
        description: 'Affiche un(e) prestation en offrant un identifiant',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: new Model(type: Prestation::class, groups: ['full']))
        )
    )]
    public function getOne(?Prestation $prestation)
    {
        try {
            if ($prestation) {

                $response =  $this->responseData($prestation, 'group_prestation', ['Content-Type' => 'application/json']);
            } else {
                $this->setMessage('Cette ressource est inexistante');
                $this->setStatusCode(300);
                $response = $this->response($prestation);
            }
        } catch (\Exception $exception) {
            $this->setMessage($exception->getMessage());
            $response = $this->response('[]');
        }
        return $response;
    }

    #[Route('/create',  methods: ['POST'])]
    /**
     * Permet de créer une nouvelle prestation.
     */
    #[OA\Post(
        summary: "Création d'une nouvelle prestation",
        description: "Permet de créer une nouvelle prestation.",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "avantage", type: "string"),
                    new OA\Property(property: "identifiantClient", type: "string"),
                ],
                type: "object"
            )
        ),
        responses: [
            new OA\Response(response: 401, description: "Invalid credentials")
        ]
    )]
    public function create(Request $request, AvantageRepository $avantageRepository, PrestationRepository $prestationRepository): Response
    {
        try {
            $data = json_decode($request->getContent(), true);
            $avantage = $avantageRepository->find($data['avantage']);
            $prestation = new Prestation();
            $prestation->setIdentifiantClient($data['identifiantClient'] ?? null);
            $prestation->setAvantage($avantage);
            $prestation->setPourcentage($avantage->getPourcentage());
            $prestation->setCreatedAt(new \DateTime());
            $prestation->setUpdatedAt(new \DateTime());

            $prestationRepository->add($prestation, true);

            $response = $this->responseData($prestation, 'group_prestation', ['Content-Type' => 'application/json']);
        } catch (\Exception $exception) {
            $this->setMessage($exception->getMessage());
            $response = $this->response('[]');
        }

        return $response;
    }

    #[Route('/create/multiple', methods: ['POST'])]
    /**
     * Crée plusieurs prestations d’un coup.
     */
    #[OA\Post(
        summary: "Création multiple prestations",
        description: "Permet de créer plusieurs prestations pour un même client",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(
                            property: "identifiantClient",
                            type: "string",
                            description: "Identifiant du client"
                        ),
                        new OA\Property(
                            property: "avantages",
                            type: "array",
                            description: "Liste des IDs d'avantages",
                            items: new OA\Items(type: "integer")
                        )
                    ],

                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Prestations créées avec succès"),
            new OA\Response(response: 400, description: "Données invalides"),
            new OA\Response(response: 401, description: "Non autorisé"),
            new OA\Response(response: 404, description: "Partenaire non trouvé")
        ]
    )]
    public function createMultiple(Request $request, AvantageRepository $avantageRepository, PrestationRepository $prestationRepository): Response
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (!isset($data['identifiantClient']) || !isset($data['avantages']) || !is_array($data['avantages'])) {
                throw new \InvalidArgumentException("Les champs 'identifiantClient' et 'avantages' (tableau) sont requis.");
            }

            $prestations = [];
            foreach ($data['avantages'] as $avantageId) {
                $avantage = $avantageRepository->find($avantageId);
                if (!$avantage) {
                    throw new \InvalidArgumentException("Avantage introuvable pour l’ID: " . $avantageId);
                }

                $prestation = new Prestation();
                $prestation->setIdentifiantClient($data['identifiantClient']);
                $prestation->setAvantage($avantage);
                $prestation->setPourcentage($avantage->getPourcentage());
                $prestation->setCreatedAt(new \DateTime());
                $prestation->setUpdatedAt(new \DateTime());

                $prestationRepository->add($prestation, false); 
                $prestations[] = $prestation;
            }

          

            return $this->responseData($prestations, 'group_prestation', ['Content-Type' => 'application/json']);
        } catch (\Exception $exception) {
            $this->setMessage($exception->getMessage());
            return $this->response('[]');
        }
    }




    #[Route('/update/{id}', methods: ['PUT', 'POST'])]
    /**
     * Met à jour un(e) prestation.
     */
    #[OA\Post(
        summary: "Mise à jour d'une prestation",
        description: "Permet de mettre à jour une prestation existante.",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "avantage", type: "string"),
                    new OA\Property(property: "identifiantClient", type: "string"),
                ],
                type: "object"
            )
        ),
        responses: [
            new OA\Response(response: 401, description: "Invalid credentials")
        ]
    )]
    public function update(Request $request, Prestation $prestation, AvantageRepository $avantageRepository, PrestationRepository $prestationRepository): Response
    {
        try {
            $data = json_decode($request->getContent(), true);

            $avantage = $avantageRepository->find($data['avantage']);

            $prestation->setIdentifiantClient($data['identifiantClient'] ?? null);
            $prestation->setAvantage($avantage);
            $prestation->setPourcentage($avantage->getPourcentage());
            $prestation->setUpdatedAt(new DateTime());

            $prestationRepository->add($prestation, true);

            $response = $this->responseData($prestation, 'group_prestation', ['Content-Type' => 'application/json']);
        } catch (\Exception $exception) {
            $this->setMessage($exception->getMessage());
            $response = $this->response('[]');
        }
        return $response;
    }


    #[Route('/update/multiple', methods: ['PUT'])]
    /**
     * Met à jour plusieurs prestations d’un coup.
     */
    #[OA\Put(
        summary: "Mise à jour multiple prestations",
        description: "Permet de mettre à jour plusieurs prestations pour un même client en un seul appel",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(
                    type: "object",
                    properties: [
                        new OA\Property(
                            property: "identifiantClient",
                            type: "string",
                            description: "Identifiant du client (appliqué à toutes les prestations)"
                        ),
                        new OA\Property(
                            property: "prestations",
                            type: "array",
                            description: "Liste des prestations à mettre à jour",
                            items: new OA\Items(
                                type: "object",
                                properties: [
                                    new OA\Property(property: "id", type: "integer", description: "ID de la prestation"),
                                    new OA\Property(property: "avantage", type: "integer", description: "Nouvel ID de l'avantage associé")
                                ],

                            )
                        )
                    ],
                    required: ["identifiantClient", "prestations"]

                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Prestations mises à jour avec succès"),
            new OA\Response(response: 400, description: "Données invalides"),
            new OA\Response(response: 401, description: "Non autorisé"),
            new OA\Response(response: 404, description: "Prestation non trouvée")
        ]
    )]
    public function updateMultiple(
        Request $request,
        AvantageRepository $avantageRepository,
        PrestationRepository $prestationRepository
    ): Response {
        try {
            $data = json_decode($request->getContent(), true);

            if (!isset($data['identifiantClient']) || !isset($data['prestations']) || !is_array($data['prestations'])) {
                throw new \InvalidArgumentException("Les champs 'identifiantClient' et 'prestations' (tableau) sont requis.");
            }

            $prestations = [];
            foreach ($data['prestations'] as $item) {
                $prestation = $prestationRepository->find($item['id'] ?? 0);

                if (!$prestation) {
                    throw new \RuntimeException("Prestation avec l'ID {$item['id']} non trouvée.");
                }

                $prestation->setIdentifiantClient($data['identifiantClient']);

                if (isset($item['avantage'])) {
                    $avantage = $avantageRepository->find($item['avantage']);
                    if (!$avantage) {
                        throw new \InvalidArgumentException("Avantage introuvable pour l’ID: " . $item['avantage']);
                    }
                    $prestation->setAvantage($avantage);
                    $prestation->setPourcentage($avantage->getPourcentage());
                }

                $prestation->setUpdatedAt(new \DateTime());

                $prestationRepository->add($prestation, false); 
                $prestations[] = $prestation;
            }

            return $this->responseData($prestations, 'group_prestation', ['Content-Type' => 'application/json']);
        } catch (\Exception $exception) {
            $this->setMessage($exception->getMessage());
            return $this->response('[]');
        }
    }



    #[Route('/delete/{id}',  methods: ['DELETE'])]
    /**
     * permet de supprimer un(e) prestation.
     */
    #[OA\Response(
        response: 200,
        description: 'permet de supprimer un(e) prestation',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: new Model(type: Prestation::class, groups: ['full']))
        )
    )]
    public function delete(Request $request, Prestation $prestation, PrestationRepository $villeRepository): Response
    {
        try {

            if ($prestation != null) {

                $villeRepository->remove($prestation, true);

                $this->setMessage("Operation effectuées avec success");
                $response = $this->response($prestation);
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

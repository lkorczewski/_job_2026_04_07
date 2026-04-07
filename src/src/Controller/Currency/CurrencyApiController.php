<?php

declare(strict_types=1);

namespace App\Controller\Currency;

use App\Enum\Route as AppRoute;
use App\Enum\NbpResponseFormat;
use App\Enum\Role;
use App\Service\Api\NbpApiInterface;
use App\Service\Currency\CurrencyImportFromNbpService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(Role::ROLE_ADMIN->value)]
class CurrencyApiController extends AbstractController
{
    public function __construct(
        private readonly NbpApiInterface $nbpApi,
        private readonly string $nbpApiFormat,
    ) {}

    #[Route(path: '/currencies/api/list', name: AppRoute::CURRENCY_API_LIST->value, methods: ['GET'])]
    public function list(): Response
    {
        return $this->render('views/currency/api_list.html.twig', [
            'search_url' => $this->generateUrl(AppRoute::CURRENCY_API_SEARCH->value),
        ]);
    }

    #[Route(path: '/currencies/api/search', name: AppRoute::CURRENCY_API_SEARCH->value, methods: ['GET'])]
    public function search(): JsonResponse
    {
        $currencies = $this->nbpApi->loadCurrencies(NbpResponseFormat::from($this->nbpApiFormat));

        return $this->json([
            'data' => array_map(
                static function ($rate): array {
                    return [
                        'currency' => $rate->currency,
                        'code' => $rate->code,
                        'mid' => current($rate->rates) ?: null,
                    ];
                },
                $currencies->rates,
            ),
        ]);
    }

    #[Route(path: '/currencies/api/add/{code}', name: AppRoute::CURRENCY_API_ADD->value, methods: ['GET'])]
    public function add(
        string $code,
        CurrencyImportFromNbpService $currencyImportFromNbpService,
    ): Response {
        $result = $currencyImportFromNbpService->import($code);

        if (!$result->success) {
            foreach ($result->messages as $message) {
                $this->addFlash('warning', $message);
            }

            return $this->redirectToRoute(AppRoute::CURRENCY_API_LIST->value);
        }

        $this->addFlash('success', 'currency.message.created');

        return $this->redirectToRoute(AppRoute::CURRENCY_LIST->value);
    }
}

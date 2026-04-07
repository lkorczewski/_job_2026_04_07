<?php

declare(strict_types=1);

namespace App\Controller\Currency;

use App\Entity\Currency\Currency;
use App\Enum\Route as AppRoute;
use App\Form\Currency\CurrencyType;
use App\Repository\Currency\CurrencyRepository;
use App\Service\DataTable\DataTableQueryFactory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CurrencyCrudController extends AbstractController
{
    #[Route(path: '/currencies', name: AppRoute::CURRENCY_LIST->value, methods: ['GET'])]
    public function list(): Response
    {
        return $this->render('views/currency/list.html.twig', [
            'search_url' => $this->generateUrl(AppRoute::CURRENCY_SEARCH->value),
            'view_url' => $this->generateUrl(AppRoute::CURRENCY_VIEW->value, ['id' => '__ID__']),
            'edit_url' => $this->generateUrl(AppRoute::CURRENCY_UPDATE->value, ['id' => '__ID__']),
            'delete_url' => $this->generateUrl(AppRoute::CURRENCY_DELETE->value, ['id' => '__ID__']),
        ]);
    }

    #[Route(path: '/currencies/search', name: AppRoute::CURRENCY_SEARCH->value, methods: ['GET'])]
    public function search(
        Request $request,
        CurrencyRepository $repository,
        DataTableQueryFactory $queryFactory,
    ): JsonResponse
    {
        $query = $queryFactory->fromRequest($request, [
            0 => 'name',
            1 => 'code',
            2 => 'value',
        ]);
        $result = $repository->findForDataTable($query);

        return $this->json([
            'draw' => $query->draw,
            'recordsTotal' => $result['count_all'],
            'recordsFiltered' => $result['count_filtered'],
            'data' => $result['data'],
        ]);
    }

    #[Route(path: '/currencies/new', name: AppRoute::CURRENCY_CREATE->value, methods: ['GET', 'POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response
    {
        $currency = new Currency();
        $form = $this->createForm(CurrencyType::class, $currency);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($currency);
            $entityManager->flush();
            $this->addFlash('success', 'currency.message.created');

            return $this->redirectToRoute(AppRoute::CURRENCY_LIST->value);
        }

        return $this->render('views/currency/form.html.twig', [
            'form' => $form->createView(),
            'title_key' => 'currency.create.title',
        ]);
    }

    #[Route(path: '/currencies/{id}/view', name: AppRoute::CURRENCY_VIEW->value, methods: ['GET'])]
    public function view(int $id, CurrencyRepository $repository): Response
    {
        $currency = $repository->find($id);
        if ($currency === null) {
            throw $this->createNotFoundException();
        }

        return $this->render('views/currency/view.html.twig', [
            'currency' => $currency,
        ]);
    }

    #[Route(path: '/currencies/{id}/edit', name: AppRoute::CURRENCY_UPDATE->value, methods: ['GET', 'POST'])]
    public function update(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager,
        CurrencyRepository $repository,
    ): Response
    {
        $currency = $repository->find($id);
        if ($currency === null) {
            throw $this->createNotFoundException();
        }

        $originalCode = (string) $currency->code;
        $form = $this->createForm(CurrencyType::class, $currency);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            if ($currency->code !== $originalCode) {
                return $this->redirectToRoute(AppRoute::CURRENCY_UPDATE->value, ['id' => $currency->getId()]);
            }

            return $this->redirectToRoute(AppRoute::CURRENCY_LIST->value);
        }

        return $this->render('views/currency/form.html.twig', [
            'form' => $form->createView(),
            'title_key' => 'currency.update.title',
        ]);
    }

    // The application uses POST and reloads only DataTables after deletion; GET is allowed only
    // for integration tests, because destructive actions should not use a safe HTTP method.
    #[Route(path: '/currencies/{id}/delete', name: AppRoute::CURRENCY_DELETE->value, methods: ['GET', 'POST'])]
    public function delete(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager,
        CurrencyRepository $repository,
    ): Response
    {
        $currency = $repository->find($id);
        if ($currency === null) {
            if ($request->isMethod(Request::METHOD_GET)) {
                throw $this->createNotFoundException();
            }

            return $this->json(['message' => 'Not found'], Response::HTTP_NOT_FOUND);
        }

        $entityManager->remove($currency);
        $entityManager->flush();

        if ($request->isMethod(Request::METHOD_GET)) {
            return $this->redirectToRoute(AppRoute::CURRENCY_LIST->value);
        }

        return $this->json(['status' => 'OK']);
    }
}

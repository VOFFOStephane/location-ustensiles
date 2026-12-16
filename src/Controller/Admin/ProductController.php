<?php

namespace App\Controller\Admin;

use App\Entity\Product;
use App\Form\ProductType;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Form\FormError;
use App\Service\FileUploader;


#[Route('/admin/product')]
#[IsGranted('ROLE_ADMIN')]
final class ProductController extends AbstractController
{
    #[Route(name: 'app_admin_product_index', methods: ['GET'])]
    public function index(ProductRepository $productRepository): Response
    {
        return $this->render('admin/product/index.html.twig', [
            'products' => $productRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_product_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        FileUploader $fileUploader
    ): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('imageFile')->getData();

            if ($imageFile) {

                try {

                    $newFilename = $fileUploader->upload($imageFile);

                    $product->setImage($newFilename);

                } catch (FileException $e) {

                    $form->get('imageFile')->addError(
                        new FormError(
                            'Une erreur est survenue lors du téléchargement de l’image.'
                        )
                    );
                }
            }
            if (!$form->isValid()) {
                return $this->render('admin/product/new.html.twig', [
                    'product' => $product,
                    'form' => $form,
                ], new Response(status: 422));
            }

            $entityManager->persist($product);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Le produit a été créé avec succès.'
            );

            return $this->redirectToRoute(
                'app_admin_product_index',
                [],
                Response::HTTP_SEE_OTHER
            );
        }


        return $this->render('admin/product/new.html.twig', [
            'product' => $product,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_product_show', methods: ['GET'])]
    public function show(Product $product): Response
    {
        return $this->render('admin/product/show.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_product_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Product $product,
        EntityManagerInterface $entityManager,
        FileUploader $fileUploader
    ): Response {
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $oldImage = null;

            $imageFile = $form->get('imageFile')->getData();

            if ($imageFile) {

                $oldImage = $product->getImage();

                try {

                    $newFilename = $fileUploader->upload($imageFile);

                    $product->setImage($newFilename);

                } catch (FileException $e) {

                    $form->get('imageFile')->addError(
                        new FormError(
                            'Une erreur est survenue lors du téléchargement de l’image.'
                        )
                    );
                }
            }

            if (!$form->isValid()) {
                return $this->render('admin/product/edit.html.twig', [
                    'product' => $product,
                    'form' => $form,
                ], new Response(status: 422));
            }

            $entityManager->flush();

            if ($oldImage !== null) {
                $fileUploader->remove($oldImage);
            }

            $this->addFlash(
                'success',
                'Le produit a été modifié avec succès.'
            );

            return $this->redirectToRoute(
                'app_admin_product_index',
                [],
                Response::HTTP_SEE_OTHER
            );
        }

        return $this->render('admin/product/edit.html.twig', [
            'product' => $product,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_product_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Product $product,
        EntityManagerInterface $entityManager,
        FileUploader $fileUploader
    ): Response {
        if (
            $this->isCsrfTokenValid(
                'delete' . $product->getId(),
                $request->getPayload()->getString('_token')
            )
        ) {

            $image = $product->getImage();

            $entityManager->remove($product);
            $entityManager->flush();

            $fileUploader->remove($image);

            $this->addFlash(
                'success',
                'Le produit a été supprimé avec succès.'
            );

        } else {

            $this->addFlash(
                'error',
                'Jeton de sécurité invalide.'
            );
        }

        return $this->redirectToRoute(
            'app_admin_product_index',
            [],
            Response::HTTP_SEE_OTHER
        );
    }
}

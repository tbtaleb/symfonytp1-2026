<?php
namespace App\Controller;

use App\Service\ProductService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
#[Route('/products', name: 'product_list')]
    public function list(ProductService $productService): Response
    {
        return $this->render('product/list.html.twig', [
            'products' => $productService->getAll()
        ]);
    }
    #[Route('/products/{id}', name: 'product_show')]
    public function show(int $id, ProductService $productService): Response
    {
        $product = $productService->getById($id);
        if (!$product) {
            throw $this->createNotFoundException('Produit non trouvé');
        }
        return $this->render('product/show.html.twig', [
            'product' => $product
        ]);
    }
}
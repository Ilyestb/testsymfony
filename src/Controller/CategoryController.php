<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;

final class CategoryController extends AbstractController
{
    #[Route('/category/{id}/books', name: 'category_books')]
    public function books(Category $category): Response
    {
        
        $books = $category->getBooks(); 

        return $this->render('category/books.html.twig', [
            'category' => $category,
            'books' => $books,
        ]);
    }

    #[Route('/categories', name: 'category_list')]
    public function index(CategoryRepository $categoryRepository): Response
    {
        $categories = $categoryRepository->findAll();

        return $this->render('category/index.html.twig', [
            'categories' => $categories,
        ]);
    }

    #[Route('/category/delete/{id}', name: 'category_delete')]
    public function delete(Category $category, EntityManagerInterface $em): Response
    {
        $em->remove($category);
        $em->flush();

        return $this->redirectToRoute('category_list');
    }

}

<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SpongebobController extends AbstractController
{
    #[Route('/spongebob', name: 'app_spongebob')]
    public function index(): Response
    {
        return $this->render('spongebob/index.html.twig', [
            'controller_name' => 'SpongebobController',
        ]);
    }
    #[Route(' /add' , name: 'adds')]
public function addStudent(): Response
{
    return new response ("Added successfuulyyyy!!!!");
}




}
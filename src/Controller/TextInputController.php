<?php

namespace App\Controller;

use App\Form\TextInputType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TextInputController extends AbstractController
{
    #[Route('/text', name: 'app_text_input', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        $form = $this->createForm(TextInputType::class);
        $form->handleRequest($request);

        $data = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->get('text')->getData();
        }

        return $this->render('text_input/index.html.twig', [
            'form' => $form->createView(),
            'data' => $data,
        ]);
    }
}

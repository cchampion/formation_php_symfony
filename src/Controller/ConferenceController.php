<?php

namespace App\Controller;

use App\Repository\CommentRepository;
use App\Repository\ConferenceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ConferenceController extends AbstractController
{
    #[Route('/conference', name: 'app_conference')]
    public function index(ConferenceRepository $conferenceRepository): Response
    {
        $conferences = $conferenceRepository->findAll();
        return $this->render('conference/index.html.twig', [
            'conferences' => $conferences,
        ]);
    }

    #[Route('/conferenceFiche/{id}', name: 'ficheConference')]
    public function show(
        string $id,
        ConferenceRepository $conferenceRepository,
        CommentRepository $commentRepository,
        Request $request
    ): Response {
        $conference = $conferenceRepository->find($id);
        $offset = max(0, $request->get('offset', 0));
        $comments = $commentRepository->getCommentPaginator($conference, $offset);
        return $this->render('conference/show.html.twig', [
            'conference' => $conference,
            'comments' => $comments,
            'previous' => $offset - 2,
            'next' => min(count($comments), $offset + 2),
        ]);
    }
}

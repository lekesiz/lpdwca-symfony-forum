<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Post;
use App\Entity\Topic;
use App\Form\PostType;
use App\Repository\CategoryRepository;
use App\Repository\TopicRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Routes publiques du forum (lecture + reply).
 */
class ForumController extends AbstractController
{
    /**
     * Page d'une categorie : liste des Topics ordonnés (épinglés en haut).
     */
    #[Route('/forum/category/{id}', name: 'category_show', requirements: ['id' => '\d+'])]
    public function category(Category $category, TopicRepository $topicRepository): Response
    {
        return $this->render('forum/category.html.twig', [
            'category' => $category,
            'topics' => $topicRepository->findByCategory($category),
        ]);
    }

    /**
     * Page d'un Topic : tous ses Posts + formulaire de reply.
     */
    #[Route('/forum/topic/{id}', name: 'topic_show', requirements: ['id' => '\d+'])]
    public function topic(Topic $topic, Request $request, EntityManagerInterface $em): Response
    {
        // Increment the view counter (simulation - en realite il faudrait un middleware ou listener)
        $topic->incrementViewCount();
        $em->flush();

        $post = new Post();
        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() && !$topic->isLocked()) {
            // Pour la demo : on prend l'utilisateur "mikail" comme auteur des replies
            $mikail = $em->getRepository(\App\Entity\User::class)->findByEmail('mikail@unistra.fr');
            $post->setAuthor($mikail);
            $post->setTopic($topic);
            $topic->touch();
            $em->persist($post);
            $em->flush();

            $this->addFlash('success', 'Votre reponse a ete publiee.');
            return $this->redirectToRoute('topic_show', ['id' => $topic->getId()]);
        }

        return $this->render('forum/topic.html.twig', [
            'topic' => $topic,
            'form' => $form->createView(),
        ]);
    }

    /**
     * Liste tous les sujets (page d'admin / vue globale).
     */
    #[Route('/forum/all', name: 'forum_all_topics')]
    public function allTopics(TopicRepository $topicRepository): Response
    {
        return $this->render('forum/all_topics.html.twig', [
            'topics' => $topicRepository->findBy([], ['updatedAt' => 'DESC']),
        ]);
    }
}

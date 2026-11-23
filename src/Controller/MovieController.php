use App\Form\MovieType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

// ... dans ta classe MovieController :

#[Route('/catalogue/{id}/modifier', name: 'app_movie_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
public function edit(Movie $movie, Request $request, EntityManagerInterface $em): Response
{
    $form = $this->createForm(MovieType::class, $movie);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em->flush(); // Pas besoin de persist() car l'entité vient de la BDD[cite: 11, 12]

        $this->addFlash('success', 'Les modifications ont bien été enregistrées.');[cite: 13]

        return $this->redirectToRoute('app_movie_show', ['id' => $movie->getId()], Response::HTTP_SEE_OTHER);
    }

    return $this->render('movie/edit.html.twig', [
        'form' => $form,
        'movie' => $movie,
    ]);
}
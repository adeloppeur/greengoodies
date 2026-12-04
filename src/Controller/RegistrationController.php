<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Page d'inscription (créée avec make:registration-form).
 * Si le formulaire est valide : on crée le client, on le connecte et on le renvoie à l'accueil.
 */
class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,                                 // la requête envoyée par le navigateur
        UserPasswordHasherInterface $userPasswordHasher,  // service qui hache les mots de passe
        Security $security,                               // service qui connecte l'utilisateur
        EntityManagerInterface $entityManager,            // service qui enregistre en base
    ): Response {
        $user = new User();                               // client vide, que le formulaire va remplir
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);                   // remplit $user avec ce qui a été tapé

        // isValid() lance le Validator : champs vides, email invalide, email déjà pris, mots de passe différents...
        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData();  // le mot de passe en clair

            // on ne range jamais le mot de passe en clair : seulement son hachage
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));

            $entityManager->persist($user);               // "prépare l'enregistrement"
            $entityManager->flush();                      // INSERT INTO user ... (enregistrement réel)

            // connexion automatique (demandée par les specs) puis redirection vers l'accueil "/"
            return $security->login($user, 'form_login', 'main');
        }

        // premier affichage, ou formulaire avec des erreurs : on (ré)affiche la page
        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }
}

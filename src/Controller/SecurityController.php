<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

/**
 * Connexion et déconnexion (créé avec make:security:form-login).
 * La vérification de l'email et du mot de passe n'est pas ici : c'est le form_login
 * de security.yaml qui s'en charge quand le formulaire est envoyé.
 */
class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // l'erreur de la dernière tentative (null si pas d'erreur)
        $error = $authenticationUtils->getLastAuthenticationError();

        // le dernier email tapé, pour ne pas avoir à le retaper
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        // jamais exécuté : le firewall (logout dans security.yaml) intercepte /logout avant
        throw new \LogicException('Cette méthode est interceptée par la clé logout du firewall.');
    }
}

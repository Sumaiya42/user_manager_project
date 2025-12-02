<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class LoginController extends AbstractController
{
    public function login(Request $request, SessionInterface $session, EntityManagerInterface $em): Response
    {
        $error = '';

        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $password = $request->request->get('password');

            $user = $em->getRepository(User::class)->findOneBy(['email' => $email]);

            if ($user && $user->getPassword() === $password) {
                if ($user->getStatus() === 'Blocked') {
                    $error = "Your account is blocked.";
                } else {
                    $session->set('user_id', $user->getId());
                    $user->setLastLogin(new \DateTime());
                    $em->flush();
                    return $this->redirect('/dashboard');
                }
            } else {
                $error = "Invalid email or password.";
            }
        }

        return $this->render('login/login.html.twig', ['error' => $error]);
    }

    public function logout(SessionInterface $session): Response
    {
        $session->clear();
        return $this->redirect('/login');
    }
}

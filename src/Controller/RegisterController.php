<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class RegisterController extends AbstractController
{
    public function register(Request $request, EntityManagerInterface $em): Response
    {
        $message = '';

        if ($request->isMethod('POST')) {
            $name = $request->request->get('name');
            $email = $request->request->get('email');
            $password = $request->request->get('password');

            if ($name && $email && $password) {
                $existing = $em->getRepository(User::class)->findOneBy(['email' => $email]);
                if ($existing) {
                    $message = "Email already registered!";
                } else {
                    $user = new User();
                    $user->setName($name)
                         ->setEmail($email)
                         ->setPassword($password)
                         ->setStatus('Unverified');
                    $em->persist($user);
                    $em->flush();
                    $message = "Registered successfully! You can now <a href='/login'>login</a>.";
                }
            } else {
                $message = "All fields are required!";
            }
        }

        return $this->render('register/register.html.twig', ['message' => $message]);
    }
}

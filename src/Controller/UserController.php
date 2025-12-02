<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\RedirectResponse;

class UserController extends AbstractController
{
    #[Route('/block', name: 'app_block', methods: ['POST'])]
    public function block(Request $request, EntityManagerInterface $em): RedirectResponse
    {
        $ids = $request->request->get('ids', []);
        foreach ($ids as $id) {
            $user = $em->getRepository(User::class)->find($id);
            if ($user) {
                $user->setStatus('Blocked');
            }
        }
        $em->flush();
        return $this->redirectToRoute('app_dashboard');
    }

    #[Route('/unblock', name: 'app_unblock', methods: ['POST'])]
    public function unblock(Request $request, EntityManagerInterface $em): RedirectResponse
    {
        $ids = $request->request->get('ids', []);
        foreach ($ids as $id) {
            $user = $em->getRepository(User::class)->find($id);
            if ($user) {
                $user->setStatus('Active');
            }
        }
        $em->flush();
        return $this->redirectToRoute('app_dashboard');
    }

    #[Route('/delete', name: 'app_delete', methods: ['POST'])]
    public function delete(Request $request, EntityManagerInterface $em): RedirectResponse
    {
        $ids = $request->request->get('ids', []);
        foreach ($ids as $id) {
            $user = $em->getRepository(User::class)->find($id);
            if ($user) {
                $em->remove($user);
            }
        }
        $em->flush();
        return $this->redirectToRoute('app_dashboard');
    }

    #[Route('/delete_unverified', name: 'app_delete_unverified', methods: ['POST'])]
    public function deleteUnverified(Request $request, EntityManagerInterface $em): RedirectResponse
    {
        $ids = $request->request->get('ids', []);
        foreach ($ids as $id) {
            $user = $em->getRepository(User::class)->find($id);
            if ($user && $user->getStatus() === 'Unverified') {
                $em->remove($user);
            }
        }
        $em->flush();
        return $this->redirectToRoute('app_dashboard');
    }
}

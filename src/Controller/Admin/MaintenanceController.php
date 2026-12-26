<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MaintenanceController extends AbstractController
{
    #[Route('/setting', name: 'app_maintenance')]
    public function index(): Response
    {
        return $this->render('admin/maintenance.html.twig', [
            'controller_name' => 'SettingController',
        ]);
    }
}

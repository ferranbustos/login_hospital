<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class NurseController extends AbstractController
{
    #[Route('/nurse/login', methods: ['POST'])]
    public function login(Request $request): JsonResponse
    {
        // Recoger datos del body (JSON)
        $data = json_decode($request->getContent(), true);

        // Ruta al archivo JSON
        $jsonPath = $this->getParameter('kernel.project_dir') . '/public/nurses.json';

        // Verificar que el archivo existe
        if (!file_exists($jsonPath)) {
            return new JsonResponse([
                'login' => false,
                'error' => 'Archivo de enfermeras no encontrado'
            ], Response::HTTP_OK);
        }

        $nurses = json_decode(file_get_contents($jsonPath), true);

        // Datos recibidos del body (Postman)
        $user = $data['user'] ?? '';
        $password = $data['password'] ?? '';

        // Validar que se enviaron los datos
        if (empty($user) || empty($password)) {
            return new JsonResponse([
                'login' => false,
                'error' => 'Usuario y contraseña son requeridos'
            ], Response::HTTP_OK);
        }

        // Comprobamos si existe el usuario
        foreach ($nurses as $nurse) {
            if ($nurse['user'] === $user && $nurse['password'] === $password) {
                return new JsonResponse([
                    'login' => true
                ], Response::HTTP_OK);
            }
        }

        // Si no se encuentra → false
        return new JsonResponse([
            'login' => false
        ], Response::HTTP_UNAUTHORIZED);
    }
}

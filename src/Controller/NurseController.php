<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

final class NurseController extends AbstractController
{
    #[Route('/nurse/login', methods: ['POST'])]
    public function login(Request $request): JsonResponse
    {
        // Recoger datos del body (JSON)
        $data = json_decode($request->getContent(), true);

        // ✅ OPCIÓN 1: Usar el directorio raíz del proyecto
        $jsonPath = $this->getParameter('kernel.project_dir') . '/public/nurses.json';
        
        // ✅ OPCIÓN 2: Alternativamente, puedes usar __DIR__ correctamente
        // $jsonPath = __DIR__ . '/../../public/nurses.json';

        // Verificar que el archivo existe
        if (!file_exists($jsonPath)) {
            return new JsonResponse([
                'login' => false,
                'error' => 'Archivo de enfermeras no encontrado'
            ], 500);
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
            ], 400);
        }

        // Comprobamos si existe el usuario
        foreach ($nurses as $nurse) {
            if ($nurse['user'] === $user && $nurse['password'] === $password) {
                return new JsonResponse(['login' => true]);
            }
        }

        // Si no se encuentra → false
        return new JsonResponse(['login' => false]);
    }
}
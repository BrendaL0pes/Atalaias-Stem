<?php

declare(strict_types=1);

namespace Atalaia\Services;

use Atalaia\Repositories\CompanyRepository;
use Atalaia\Support\HttpException;
use Atalaia\Support\Validator;

class CompanyService
{
    public function __construct(private readonly CompanyRepository $companyRepository)
    {
    }

    public function getProfile(int $userId): array
    {
        $company = $this->companyRepository->findByUserId($userId);
        if ($company === null) {
            throw new HttpException('Perfil empresarial não encontrado.', 404);
        }

        return [
            'id' => (int) $company['id'],
            'user_id' => (int) $company['user_id'],
            'name' => (string) $company['name'],
            'description' => $company['description'],
            'website' => $company['website'],
        ];
    }

    public function updateProfile(int $userId, array $input): array
    {
        $company = $this->companyRepository->findByUserId($userId);
        if ($company === null) {
            throw new HttpException('Perfil empresarial não encontrado.', 404);
        }

        $name = isset($input['name']) ? trim((string) $input['name']) : (string) $company['name'];
        $description = array_key_exists('description', $input)
            ? (trim((string) $input['description']) !== '' ? trim((string) $input['description']) : null)
            : $company['description'];
        $website = array_key_exists('website', $input)
            ? (trim((string) $input['website']) !== '' ? trim((string) $input['website']) : null)
            : $company['website'];

        $validator = (new Validator())
            ->required('name', $name, 'Nome da empresa')
            ->maxLength('name', $name, 150, 'Nome da empresa')
            ->maxLength('website', $website, 255, 'Website');

        if ($validator->fails()) {
            throw new HttpException('Dados da empresa inválidos.', 422, $validator->errors());
        }

        $this->companyRepository->update((int) $company['id'], [
            'name' => $name,
            'description' => $description,
            'website' => $website,
        ]);

        return $this->getProfile($userId);
    }
}

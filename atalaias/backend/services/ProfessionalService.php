<?php

declare(strict_types=1);

namespace Atalaia\Services;

use Atalaia\Repositories\ProfessionalRepository;
use Atalaia\Repositories\UserRepository;
use Atalaia\Support\HttpException;
use Atalaia\Support\Validator;

class ProfessionalService
{
    public function __construct(
        private readonly ProfessionalRepository $professionalRepository,
        private readonly UserRepository $userRepository
    ) {
    }

    public function getProfile(int $userId): array
    {
        $user = $this->userRepository->findById($userId);
        $profile = $this->professionalRepository->findByUserId($userId);

        if ($user === null || $profile === null) {
            throw new HttpException('Perfil profissional não encontrado.', 404);
        }

        $professionalId = (int) $profile['id'];
        $workLocations = $this->professionalRepository->getWorkLocations($professionalId);
        $areas = $this->professionalRepository->getAreas($professionalId);
        $skills = $this->professionalRepository->getSkills($professionalId);
        $links = $this->professionalRepository->getLinks($professionalId);
        $education = $this->castCurrentFlags($this->professionalRepository->getEducation($professionalId));
        $projects = $this->professionalRepository->getProjects($professionalId);
        $certifications = $this->professionalRepository->getCertifications($professionalId);
        $experiences = $this->castCurrentFlags($this->professionalRepository->getExperiences($professionalId));
        $extracurriculars = $this->professionalRepository->getExtracurriculars($professionalId);
        $languages = $this->professionalRepository->getLanguages($professionalId);

        $readiness = self::evaluateRecommendationReadiness($profile, $areas, $skills, $workLocations);

        return [
            'id' => $professionalId,
            'user_id' => $userId,
            'name' => $user['name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'avatar_url' => $profile['avatar_url'],
            'bio' => $profile['bio'],
            'area' => $profile['area'],
            'experience_level' => $profile['experience_level'],
            'accepts_remote' => (bool) $profile['accepts_remote'],
            'accepts_hybrid' => (bool) $profile['accepts_hybrid'],
            'accepts_onsite' => (bool) $profile['accepts_onsite'],
            'location' => $profile['location'],
            'portfolio_url' => $profile['portfolio_url'],
            'visible_to_companies' => (bool) $profile['visible_to_companies'],
            'work_locations' => $workLocations,
            'areas' => $areas,
            'skills' => $skills,
            'links' => $links,
            'education' => $education,
            'projects' => $projects,
            'certifications' => $certifications,
            'experiences' => $experiences,
            'extracurriculars' => $extracurriculars,
            'languages' => $languages,
            'recommendation_readiness' => $readiness,
            'updated_at' => $profile['updated_at'],
        ];
    }

    public function updateProfile(int $userId, array $input): array
    {
        $profile = $this->professionalRepository->findByUserId($userId);
        if ($profile === null) {
            throw new HttpException('Perfil profissional não encontrado.', 404);
        }

        $professionalId = (int) $profile['id'];

        $avatarUrl = $this->nullableTrimmed($input['avatar_url'] ?? $profile['avatar_url']);
        $bio = $this->nullableTrimmed($input['bio'] ?? $profile['bio']);
        $area = $this->nullableTrimmed($input['area'] ?? $profile['area']);
        $experienceLevel = $this->nullableTrimmed($input['experience_level'] ?? $profile['experience_level']);
        $location = $this->nullableTrimmed($input['location'] ?? $profile['location']);
        $portfolioUrl = $this->nullableTrimmed($input['portfolio_url'] ?? $profile['portfolio_url']);

        $acceptsRemote = array_key_exists('accepts_remote', $input)
            ? (bool) $input['accepts_remote']
            : (bool) $profile['accepts_remote'];
        $acceptsHybrid = array_key_exists('accepts_hybrid', $input)
            ? (bool) $input['accepts_hybrid']
            : (bool) $profile['accepts_hybrid'];
        $acceptsOnsite = array_key_exists('accepts_onsite', $input)
            ? (bool) $input['accepts_onsite']
            : (bool) $profile['accepts_onsite'];

        $validator = (new Validator())
            ->maxLength('avatar_url', $avatarUrl, 255, 'Foto de perfil')
            ->maxLength('area', $area, 80, 'Área de interesse')
            ->maxLength('experience_level', $experienceLevel, 30, 'Nível de experiência')
            ->maxLength('location', $location, 120, 'Localização')
            ->maxLength('portfolio_url', $portfolioUrl, 255, 'Portfólio');

        if ($validator->fails()) {
            throw new HttpException('Dados do perfil inválidos.', 422, $validator->errors());
        }

        $this->professionalRepository->updateProfile($professionalId, [
            'avatar_url' => $avatarUrl,
            'bio' => $bio,
            'area' => $area,
            'experience_level' => $experienceLevel,
            'accepts_remote' => $acceptsRemote,
            'accepts_hybrid' => $acceptsHybrid,
            'accepts_onsite' => $acceptsOnsite,
            'location' => $location,
            'portfolio_url' => $portfolioUrl,
        ]);

        if (array_key_exists('phone', $input)) {
            $phone = $this->nullableTrimmed($input['phone']);
            if ($phone !== null && strlen($phone) > 30) {
                throw new HttpException('Dados do perfil inválidos.', 422, [
                    'phone' => 'Telefone deve ter no máximo 30 caracteres.',
                ]);
            }
            $this->userRepository->updatePhone($userId, $phone);
        }

        if (isset($input['work_locations']) && is_array($input['work_locations'])) {
            $normalizedLocations = [];
            foreach ($input['work_locations'] as $loc) {
                if (!is_array($loc)) {
                    continue;
                }
                $city = trim((string) ($loc['city'] ?? ''));
                $state = strtoupper(trim((string) ($loc['state'] ?? '')));
                if ($city !== '' && strlen($state) === 2) {
                    $normalizedLocations[] = ['city' => $city, 'state' => $state];
                }
            }
            $this->professionalRepository->replaceWorkLocations($professionalId, $normalizedLocations);
        }

        if (isset($input['areas']) && is_array($input['areas'])) {
            $normalizedAreas = [];
            foreach ($input['areas'] as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $name = trim((string) ($item['name'] ?? ''));
                $type = (string) ($item['area_type'] ?? 'interest');
                if ($name !== '' && in_array($type, ['practice', 'interest'], true)) {
                    $normalizedAreas[] = ['name' => $name, 'area_type' => $type];
                }
            }
            $this->professionalRepository->replaceAreas($professionalId, $normalizedAreas);
        }

        if (isset($input['skills']) && is_array($input['skills'])) {
            $normalizedSkills = [];
            foreach ($input['skills'] as $skill) {
                if (!is_array($skill) || !isset($skill['skill_id'])) {
                    continue;
                }
                $skillId = (int) $skill['skill_id'];
                if ($skillId > 0) {
                    $normalizedSkills[] = [
                        'skill_id' => $skillId,
                        'proficiency_level' => $this->nullableTrimmed($skill['proficiency_level'] ?? null),
                        'evidence_url' => $this->nullableTrimmed($skill['evidence_url'] ?? null),
                    ];
                }
            }
            $this->professionalRepository->replaceSkills($professionalId, $normalizedSkills);
        }

        if (isset($input['links']) && is_array($input['links'])) {
            $normalizedLinks = [];
            foreach ($input['links'] as $link) {
                if (!is_array($link)) {
                    continue;
                }
                $platform = trim((string) ($link['platform'] ?? ''));
                $url = trim((string) ($link['url'] ?? ''));
                if ($platform !== '' && $url !== '') {
                    $normalizedLinks[] = [
                        'platform' => $platform,
                        'url' => $url,
                        'is_public' => array_key_exists('is_public', $link) ? (bool) $link['is_public'] : true,
                    ];
                }
            }
            $this->professionalRepository->replaceLinks($professionalId, $normalizedLinks);
        }

        return $this->getProfile($userId);
    }

    public function updateVisibility(int $userId, array $input): array
    {
        $profile = $this->professionalRepository->findByUserId($userId);
        if ($profile === null) {
            throw new HttpException('Perfil profissional não encontrado.', 404);
        }

        if (!array_key_exists('visible_to_companies', $input) || !is_bool($input['visible_to_companies'])) {
            throw new HttpException('Informe um valor booleano para visible_to_companies.', 422, [
                'visible_to_companies' => 'Campo obrigatório (true ou false).',
            ]);
        }

        $visible = $input['visible_to_companies'];
        $this->professionalRepository->updateVisibility((int) $profile['id'], $visible);

        return [
            'status' => 'ok',
            'visible_to_companies' => $visible,
            'message' => $visible
                ? 'Seu perfil está visível para empresas em oportunidades compatíveis.'
                : 'Seu perfil está privado. Você continuará recebendo recomendações normalmente.',
        ];
    }

    public function updateEducation(int $userId, array $input): array
    {
        $professionalId = $this->requireProfessionalId($userId);
        $items = [];
        foreach ($this->arrayItems($input, 'education') as $row) {
            $institution = $this->nullableTrimmed($row['institution'] ?? null);
            $course = $this->nullableTrimmed($row['course'] ?? null);
            if ($institution === null || $course === null) {
                continue;
            }
            $items[] = [
                'institution' => $institution,
                'course' => $course,
                'degree_level' => $this->nullableTrimmed($row['degree_level'] ?? null),
                'start_date' => $this->nullableDate($row['start_date'] ?? null),
                'end_date' => $this->nullableDate($row['end_date'] ?? null),
                'is_current' => !empty($row['is_current']) ? 1 : 0,
            ];
        }
        $this->professionalRepository->replaceEducation($professionalId, $items);

        return $this->getProfile($userId);
    }

    public function updateProjects(int $userId, array $input): array
    {
        $professionalId = $this->requireProfessionalId($userId);
        $items = [];
        foreach ($this->arrayItems($input, 'projects') as $row) {
            $title = $this->nullableTrimmed($row['title'] ?? null);
            if ($title === null) {
                continue;
            }
            $items[] = [
                'title' => $title,
                'description' => $this->nullableTrimmed($row['description'] ?? null),
                'url' => $this->nullableTrimmed($row['url'] ?? null),
            ];
        }
        $this->professionalRepository->replaceProjects($professionalId, $items);

        return $this->getProfile($userId);
    }

    public function updateCertifications(int $userId, array $input): array
    {
        $professionalId = $this->requireProfessionalId($userId);
        $items = [];
        foreach ($this->arrayItems($input, 'certifications') as $row) {
            $title = $this->nullableTrimmed($row['title'] ?? null);
            if ($title === null) {
                continue;
            }
            $items[] = [
                'title' => $title,
                'issuer' => $this->nullableTrimmed($row['issuer'] ?? null),
                'issued_at' => $this->nullableDate($row['issued_at'] ?? null),
                'credential_url' => $this->nullableTrimmed($row['credential_url'] ?? null),
            ];
        }
        $this->professionalRepository->replaceCertifications($professionalId, $items);

        return $this->getProfile($userId);
    }

    public function updateExperiences(int $userId, array $input): array
    {
        $professionalId = $this->requireProfessionalId($userId);
        $items = [];
        foreach ($this->arrayItems($input, 'experiences') as $row) {
            $companyName = $this->nullableTrimmed($row['company_name'] ?? null);
            $roleTitle = $this->nullableTrimmed($row['role_title'] ?? null);
            if ($companyName === null || $roleTitle === null) {
                continue;
            }
            $items[] = [
                'company_name' => $companyName,
                'role_title' => $roleTitle,
                'description' => $this->nullableTrimmed($row['description'] ?? null),
                'start_date' => $this->nullableDate($row['start_date'] ?? null),
                'end_date' => $this->nullableDate($row['end_date'] ?? null),
                'is_current' => !empty($row['is_current']) ? 1 : 0,
            ];
        }
        $this->professionalRepository->replaceExperiences($professionalId, $items);

        return $this->getProfile($userId);
    }

    public function updateExtracurriculars(int $userId, array $input): array
    {
        $professionalId = $this->requireProfessionalId($userId);
        $items = [];
        foreach ($this->arrayItems($input, 'extracurriculars') as $row) {
            $title = $this->nullableTrimmed($row['title'] ?? null);
            if ($title === null) {
                continue;
            }
            $items[] = [
                'title' => $title,
                'organization' => $this->nullableTrimmed($row['organization'] ?? null),
                'description' => $this->nullableTrimmed($row['description'] ?? null),
                'start_date' => $this->nullableDate($row['start_date'] ?? null),
                'end_date' => $this->nullableDate($row['end_date'] ?? null),
            ];
        }
        $this->professionalRepository->replaceExtracurriculars($professionalId, $items);

        return $this->getProfile($userId);
    }

    public function updateLanguages(int $userId, array $input): array
    {
        $professionalId = $this->requireProfessionalId($userId);
        $items = [];
        $seen = [];
        foreach ($this->arrayItems($input, 'languages') as $row) {
            $language = $this->nullableTrimmed($row['language'] ?? null);
            if ($language === null) {
                continue;
            }
            $key = mb_strtolower($language);
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $items[] = [
                'language' => $language,
                'proficiency_level' => $this->nullableTrimmed($row['proficiency_level'] ?? null),
            ];
        }
        $this->professionalRepository->replaceLanguages($professionalId, $items);

        return $this->getProfile($userId);
    }

    /**
     * Avalia quais dados ainda faltam para habilitar recomendações.
     *
     * @return array{ready: bool, missing: string[]}
     */
    public static function evaluateRecommendationReadiness(
        array $profile,
        array $areas,
        array $skills,
        array $workLocations
    ): array {
        $missing = [];

        $hasArea = trim((string) ($profile['area'] ?? '')) !== '' || $areas !== [];
        if (!$hasArea) {
            $missing[] = 'Área de interesse';
        }

        if ($skills === []) {
            $missing[] = 'Competências (skills)';
        }

        if (trim((string) ($profile['experience_level'] ?? '')) === '') {
            $missing[] = 'Nível de experiência profissional';
        }

        $acceptsRemote = (bool) ($profile['accepts_remote'] ?? false);
        $acceptsHybrid = (bool) ($profile['accepts_hybrid'] ?? false);
        $acceptsOnsite = (bool) ($profile['accepts_onsite'] ?? false);

        if (!$acceptsRemote && !$acceptsHybrid && !$acceptsOnsite) {
            $missing[] = 'Modalidade de trabalho aceita (remoto, híbrido ou presencial)';
        }

        if (($acceptsHybrid || $acceptsOnsite) && $workLocations === []) {
            $missing[] = 'Localidades de trabalho aceitas (município e UF)';
        }

        return [
            'ready' => $missing === [],
            'missing' => $missing,
        ];
    }

    private function nullableTrimmed(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim((string) $value);
        return $trimmed === '' ? null : $trimmed;
    }

    private function nullableDate(mixed $value): ?string
    {
        $trimmed = $this->nullableTrimmed($value);
        if ($trimmed === null) {
            return null;
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $trimmed)) {
            return null;
        }

        return $trimmed;
    }

    private function requireProfessionalId(int $userId): int
    {
        $profile = $this->professionalRepository->findByUserId($userId);
        if ($profile === null) {
            throw new HttpException('Perfil profissional não encontrado.', 404);
        }

        return (int) $profile['id'];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function arrayItems(array $input, string $key): array
    {
        $items = $input[$key] ?? [];
        if (!is_array($items)) {
            throw new HttpException('Dados inválidos.', 422, [
                $key => 'Envie uma lista de itens.',
            ]);
        }

        $normalized = [];
        foreach ($items as $item) {
            if (is_array($item)) {
                $normalized[] = $item;
            }
        }

        return $normalized;
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @return array<int, array<string, mixed>>
     */
    private function castCurrentFlags(array $rows): array
    {
        foreach ($rows as &$row) {
            if (array_key_exists('is_current', $row)) {
                $row['is_current'] = (bool) $row['is_current'];
            }
        }

        return $rows;
    }
}

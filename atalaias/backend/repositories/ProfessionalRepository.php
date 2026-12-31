<?php

declare(strict_types=1);

namespace Atalaia\Repositories;

use PDO;

class ProfessionalRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function createEmpty(int $userId): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO professionals (user_id, visible_to_companies) VALUES (:user_id, 0)'
        );
        $stmt->execute(['user_id' => $userId]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, avatar_url, bio, area, experience_level, work_mode,
                    accepts_remote, accepts_hybrid, accepts_onsite,
                    location, portfolio_url, visible_to_companies, updated_at
             FROM professionals
             WHERE user_id = :user_id
             LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return is_array($row) ? $row : null;
    }

    public function updateProfile(int $professionalId, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE professionals
             SET avatar_url = :avatar_url,
                 bio = :bio,
                 area = :area,
                 experience_level = :experience_level,
                 accepts_remote = :accepts_remote,
                 accepts_hybrid = :accepts_hybrid,
                 accepts_onsite = :accepts_onsite,
                 location = :location,
                 portfolio_url = :portfolio_url
             WHERE id = :id'
        );
        $stmt->execute([
            'avatar_url' => $data['avatar_url'],
            'bio' => $data['bio'],
            'area' => $data['area'],
            'experience_level' => $data['experience_level'],
            'accepts_remote' => $data['accepts_remote'] ? 1 : 0,
            'accepts_hybrid' => $data['accepts_hybrid'] ? 1 : 0,
            'accepts_onsite' => $data['accepts_onsite'] ? 1 : 0,
            'location' => $data['location'],
            'portfolio_url' => $data['portfolio_url'],
            'id' => $professionalId,
        ]);
    }

    public function updateVisibility(int $professionalId, bool $visible): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE professionals SET visible_to_companies = :visible WHERE id = :id'
        );
        $stmt->execute([
            'visible' => $visible ? 1 : 0,
            'id' => $professionalId,
        ]);
    }

    public function getWorkLocations(int $professionalId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, city, state
             FROM professional_work_locations
             WHERE professional_id = :professional_id
             ORDER BY state ASC, city ASC'
        );
        $stmt->execute(['professional_id' => $professionalId]);

        return $stmt->fetchAll() ?: [];
    }

    /**
     * @param array<int, array{city: string, state: string}> $locations
     */
    public function replaceWorkLocations(int $professionalId, array $locations): void
    {
        $delete = $this->pdo->prepare(
            'DELETE FROM professional_work_locations WHERE professional_id = :professional_id'
        );
        $delete->execute(['professional_id' => $professionalId]);

        $insert = $this->pdo->prepare(
            'INSERT IGNORE INTO professional_work_locations (professional_id, city, state)
             VALUES (:professional_id, :city, :state)'
        );
        foreach ($locations as $loc) {
            $insert->execute([
                'professional_id' => $professionalId,
                'city' => $loc['city'],
                'state' => $loc['state'],
            ]);
        }
    }

    public function getAreas(int $professionalId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, area_type
             FROM professional_areas
             WHERE professional_id = :professional_id
             ORDER BY area_type ASC, name ASC'
        );
        $stmt->execute(['professional_id' => $professionalId]);

        return $stmt->fetchAll() ?: [];
    }

    /**
     * @param array<int, array{name: string, area_type: string}> $areas
     */
    public function replaceAreas(int $professionalId, array $areas): void
    {
        $delete = $this->pdo->prepare(
            'DELETE FROM professional_areas WHERE professional_id = :professional_id'
        );
        $delete->execute(['professional_id' => $professionalId]);

        $insert = $this->pdo->prepare(
            'INSERT IGNORE INTO professional_areas (professional_id, name, area_type)
             VALUES (:professional_id, :name, :area_type)'
        );
        foreach ($areas as $area) {
            $insert->execute([
                'professional_id' => $professionalId,
                'name' => $area['name'],
                'area_type' => $area['area_type'],
            ]);
        }
    }

    public function getSkills(int $professionalId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT ps.skill_id, s.name, s.category, ps.proficiency_level, ps.evidence_url
             FROM professional_skills ps
             INNER JOIN skills s ON s.id = ps.skill_id
             WHERE ps.professional_id = :professional_id
             ORDER BY s.name ASC'
        );
        $stmt->execute(['professional_id' => $professionalId]);

        return $stmt->fetchAll() ?: [];
    }

    /**
     * @param array<int, array{skill_id: int, proficiency_level: ?string, evidence_url: ?string}> $skills
     */
    public function replaceSkills(int $professionalId, array $skills): void
    {
        $delete = $this->pdo->prepare(
            'DELETE FROM professional_skills WHERE professional_id = :professional_id'
        );
        $delete->execute(['professional_id' => $professionalId]);

        $insert = $this->pdo->prepare(
            'INSERT INTO professional_skills (professional_id, skill_id, proficiency_level, evidence_url)
             VALUES (:professional_id, :skill_id, :proficiency_level, :evidence_url)'
        );
        foreach ($skills as $skill) {
            $insert->execute([
                'professional_id' => $professionalId,
                'skill_id' => $skill['skill_id'],
                'proficiency_level' => $skill['proficiency_level'] ?? null,
                'evidence_url' => $skill['evidence_url'] ?? null,
            ]);
        }
    }

    public function getLinks(int $professionalId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, platform, url, is_public
             FROM professional_links
             WHERE professional_id = :professional_id
             ORDER BY id ASC'
        );
        $stmt->execute(['professional_id' => $professionalId]);

        return $stmt->fetchAll() ?: [];
    }

    /**
     * @param array<int, array{platform: string, url: string, is_public: bool}> $links
     */
    public function replaceLinks(int $professionalId, array $links): void
    {
        $delete = $this->pdo->prepare(
            'DELETE FROM professional_links WHERE professional_id = :professional_id'
        );
        $delete->execute(['professional_id' => $professionalId]);

        $insert = $this->pdo->prepare(
            'INSERT INTO professional_links (professional_id, platform, url, is_public)
             VALUES (:professional_id, :platform, :url, :is_public)'
        );
        foreach ($links as $link) {
            $insert->execute([
                'professional_id' => $professionalId,
                'platform' => $link['platform'],
                'url' => $link['url'],
                'is_public' => $link['is_public'] ? 1 : 0,
            ]);
        }
    }

    public function getEducation(int $professionalId): array
    {
        return $this->fetchRows(
            'SELECT id, institution, course, degree_level, start_date, end_date, is_current
             FROM professional_education
             WHERE professional_id = :professional_id
             ORDER BY id ASC',
            $professionalId
        );
    }

    /**
     * @param array<int, array<string, mixed>> $items
     */
    public function replaceEducation(int $professionalId, array $items): void
    {
        $this->replaceCollection(
            'professional_education',
            $professionalId,
            'INSERT INTO professional_education
                (professional_id, institution, course, degree_level, start_date, end_date, is_current)
             VALUES
                (:professional_id, :institution, :course, :degree_level, :start_date, :end_date, :is_current)',
            $items
        );
    }

    public function getProjects(int $professionalId): array
    {
        return $this->fetchRows(
            'SELECT id, title, description, url
             FROM professional_projects
             WHERE professional_id = :professional_id
             ORDER BY id ASC',
            $professionalId
        );
    }

    /**
     * @param array<int, array<string, mixed>> $items
     */
    public function replaceProjects(int $professionalId, array $items): void
    {
        $this->replaceCollection(
            'professional_projects',
            $professionalId,
            'INSERT INTO professional_projects (professional_id, title, description, url)
             VALUES (:professional_id, :title, :description, :url)',
            $items
        );
    }

    public function getCertifications(int $professionalId): array
    {
        return $this->fetchRows(
            'SELECT id, title, issuer, issued_at, credential_url
             FROM professional_certifications
             WHERE professional_id = :professional_id
             ORDER BY id ASC',
            $professionalId
        );
    }

    /**
     * @param array<int, array<string, mixed>> $items
     */
    public function replaceCertifications(int $professionalId, array $items): void
    {
        $this->replaceCollection(
            'professional_certifications',
            $professionalId,
            'INSERT INTO professional_certifications
                (professional_id, title, issuer, issued_at, credential_url)
             VALUES
                (:professional_id, :title, :issuer, :issued_at, :credential_url)',
            $items
        );
    }

    public function getExperiences(int $professionalId): array
    {
        return $this->fetchRows(
            'SELECT id, company_name, role_title, description, start_date, end_date, is_current
             FROM professional_experiences
             WHERE professional_id = :professional_id
             ORDER BY id ASC',
            $professionalId
        );
    }

    /**
     * @param array<int, array<string, mixed>> $items
     */
    public function replaceExperiences(int $professionalId, array $items): void
    {
        $this->replaceCollection(
            'professional_experiences',
            $professionalId,
            'INSERT INTO professional_experiences
                (professional_id, company_name, role_title, description, start_date, end_date, is_current)
             VALUES
                (:professional_id, :company_name, :role_title, :description, :start_date, :end_date, :is_current)',
            $items
        );
    }

    public function getExtracurriculars(int $professionalId): array
    {
        return $this->fetchRows(
            'SELECT id, title, organization, description, start_date, end_date
             FROM professional_extracurriculars
             WHERE professional_id = :professional_id
             ORDER BY id ASC',
            $professionalId
        );
    }

    /**
     * @param array<int, array<string, mixed>> $items
     */
    public function replaceExtracurriculars(int $professionalId, array $items): void
    {
        $this->replaceCollection(
            'professional_extracurriculars',
            $professionalId,
            'INSERT INTO professional_extracurriculars
                (professional_id, title, organization, description, start_date, end_date)
             VALUES
                (:professional_id, :title, :organization, :description, :start_date, :end_date)',
            $items
        );
    }

    public function getLanguages(int $professionalId): array
    {
        return $this->fetchRows(
            'SELECT id, language, proficiency_level
             FROM professional_languages
             WHERE professional_id = :professional_id
             ORDER BY language ASC',
            $professionalId
        );
    }

    /**
     * @param array<int, array<string, mixed>> $items
     */
    public function replaceLanguages(int $professionalId, array $items): void
    {
        $this->replaceCollection(
            'professional_languages',
            $professionalId,
            'INSERT INTO professional_languages (professional_id, language, proficiency_level)
             VALUES (:professional_id, :language, :proficiency_level)',
            $items
        );
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function fetchRows(string $sql, int $professionalId): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['professional_id' => $professionalId]);

        return $stmt->fetchAll() ?: [];
    }

    /**
     * @param array<int, array<string, mixed>> $items
     */
    private function replaceCollection(string $table, int $professionalId, string $insertSql, array $items): void
    {
        $delete = $this->pdo->prepare("DELETE FROM {$table} WHERE professional_id = :professional_id");
        $delete->execute(['professional_id' => $professionalId]);

        $insert = $this->pdo->prepare($insertSql);
        foreach ($items as $item) {
            $payload = ['professional_id' => $professionalId] + $item;
            $insert->execute($payload);
        }
    }
}

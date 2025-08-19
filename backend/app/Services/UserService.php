<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\BaseCrudService;
use App\Core\CrudException;
use App\Models\UtilisateurModel;
use App\Services\MailService;
use PDO;

class UserService extends BaseCrudService
{
    private const ALLOWED_ROLES = ['citoyen', 'municipalite', 'administrateur'];

    public function __construct(
        PDO $pdo,
        private readonly MailService $mailService
    ) {
        parent::__construct($pdo, 'utilisateurs', UtilisateurModel::class);
    }

    protected function defineRelations(): void
    {
        // Aucune relation définie pour le moment
        // Vous pouvez ajouter des relations ici si nécessaire
        // Par exemple:
        // $this->addRelation('projets', new Relation(Relation::HAS_MANY, 'projets', 'utilisateur_id'));
    }

    protected function beforeCreate(array $data): array
    {
        if (isset($data['mot_de_passe'])) {
            $data['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT);
        }
        return $data;
    }

    protected function beforeUpdate(int|string $id, array $data): array
    {
        if (!empty($data['mot_de_passe'])) {
            $data['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT);
        } else {
            unset($data['mot_de_passe']);
        }
        return $data;
    }

    public function findByEmail(string $email): ?UtilisateurModel
    {
        $users = $this->findBy(['email' => $email]);
        return !empty($users) ? $users[0] : null;
    }

    public function verifyCredentials(string $email, string $password): ?UtilisateurModel
    {
        $user = $this->findByEmail($email);
        if (!$user || !password_verify($password, $user->mot_de_passe)) {
            return null;
        }
        return $user;
    }

    public function updateRole(int $userId, string $role): bool
    {
        if (!in_array($role, self::ALLOWED_ROLES, true)) {
            throw new CrudException('Rôle invalide.');
        }

        $user = $this->read($userId);
        if (!$user) {
            throw new CrudException('Utilisateur introuvable.');
        }

        $sql = 'UPDATE utilisateurs SET role = :role WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':role', $role, PDO::PARAM_STR);
        $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
        $success = $stmt->execute();

        if ($success) {
            $this->mailService->sendEmail(
                [$user->email],
                'Mise à jour de votre rôle',
                __DIR__ . '/../../templates/emails/role_changed.html',
                [
                    'userName' => $user->nom,
                    'userRole' => $role,
                ]
            );
        }
        return $success;
    }

    public function changePassword(int $userId, string $newPassword): bool
    {
        if (empty($newPassword)) {
            throw new CrudException('Le mot de passe ne peut pas être vide.');
        }

        $userModel = new UtilisateurModel();
        $userModel->mot_de_passe = $newPassword;
        $success = $this->update($userId, $userModel) !== null;
        if ($success) {
            $user = $this->read($userId);
            if ($user) {
                $this->mailService->sendEmail(
                    [$user->email],
                    'Votre mot de passe a été modifié',
                    __DIR__ . '/../../templates/emails/password_changed.html',
                    [
                        'userName' => $user->nom,
                        'userEmail' => $user->email,
                    ]
                );
            }
        }
        return $success;
    }

    public function createUser(string $nom, string $email, string $mot_de_passe, string $role = 'citoyen'): UtilisateurModel
    {
        if (!in_array($role, self::ALLOWED_ROLES, true)) {
            throw new CrudException('Rôle invalide.');
        }

        $user = new UtilisateurModel();
        $user->nom = $nom;
        $user->email = $email;
        $user->mot_de_passe = $mot_de_passe;
        $user->role = $role;

        return $this->create($user);
    }
}
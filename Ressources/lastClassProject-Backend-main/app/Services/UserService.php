<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\BaseCrudService;
use App\Core\CrudException;
use App\Core\Relation;
use App\Models\ArticleModel;
use App\Models\AnnotationModel;
use App\Models\EvaluationModel;
use App\Models\LogModel;
use App\Models\UserModel;
use App\Services\LogService;
use App\Services\MailService;
use PDO;

class UserService extends BaseCrudService
{
    private const ALLOWED_ROLES = ['auteur', 'evaluateur', 'editeur', 'admin'];

    public function __construct(
        PDO $pdo,
        private readonly LogService $logService,
        private readonly MailService $mailService
    ) {
        parent::__construct($pdo, 'utilisateurs', UserModel::class);
    }

    protected function defineRelations(): void
    {
        $this->addRelation('articles', new Relation(type: 'hasMany', relatedTable: 'articles', foreignKey: 'auteur_id', localKey: 'id', relatedModel: ArticleModel::class));
        $this->addRelation('annotations', new Relation(type: 'hasMany', relatedTable: 'annotations', foreignKey: 'evaluateur_id', localKey: 'id', relatedModel: AnnotationModel::class));
        $this->addRelation('evaluations', new Relation(type: 'hasMany', relatedTable: 'evaluations', foreignKey: 'evaluateur_id', localKey: 'id', relatedModel: EvaluationModel::class));
        $this->addRelation('logs', new Relation(type: 'hasMany', relatedTable: 'logs', foreignKey: 'user_id', localKey: 'id', relatedModel: LogModel::class));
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

    protected function afterCreate(int|string $id, array $data): void
    {
        $this->logService->record($id, 'user_created', 'user', $id, $data);
        $createdUser = $this->read($id);
        if ($createdUser) {
            $this->mailService->sendEmail(
                [$createdUser->email],
                'Bienvenue sur notre plateforme !',
                __DIR__ . '/../../templates/emails/welcome.html',
                [
                    'userName' => $createdUser->nom,
                    'userEmail' => $createdUser->email,
                ]
            );
        }
    }

    public function findByEmail(string $email): ?UserModel
    {
        $users = $this->findBy(['email' => $email]);
        return !empty($users) ? $users[0] : null;
    }

    public function verifyCredentials(string $email, string $password): ?UserModel
    {
        $user = $this->findByEmail($email);
        if (!$user || !password_verify($password, $user->mot_de_passe)) {
            return null;
        }
        $this->logService->record($user->id, 'user_login', 'user', $user->id);
        return $user;
    }

    public function getEvaluators(int $page = 1, int $perPage = 10, string $orderBy = 'nom', string $orderDirection = 'ASC'): array
    {
        return $this->paginate($page, $perPage, $orderBy, $orderDirection, ['role' => 'evaluateur']);
    }

    public function getEditors(int $page = 1, int $perPage = 10, string $orderBy = 'nom', string $orderDirection = 'ASC'): array
    {
        return $this->paginate($page, $perPage, $orderBy, $orderDirection, ['role' => 'editeur']);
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
            $this->logService->record($userId, 'user_role_updated', 'user', $userId, ['new_role' => $role]);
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

        $userModel = new UserModel();
        $userModel->mot_de_passe = $newPassword;
        $success = $this->update($userId, $userModel) !== null;
        if ($success) {
            $this->logService->record($userId, 'user_password_changed', 'user', $userId);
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

    public function createUser(string $nom, string $email, string $mot_de_passe, string $role = 'auteur'): UserModel
    {
        if (!in_array($role, self::ALLOWED_ROLES, true)) {
            throw new CrudException('Rôle invalide.');
        }

        $user = new UserModel();
        $user->nom = $nom;
        $user->email = $email;
        $user->mot_de_passe = $mot_de_passe;
        $user->role = $role;

        return $this->create($user);
    }
}

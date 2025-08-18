<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\BaseCrudService;
use App\Core\CrudException;
use App\Core\Relation;
use App\Models\AnnotationModel;
use App\Models\ArticleModel;
use App\Models\UserModel;
use App\Services\LogService;
use App\Services\MailService;
use PDO;

class AnnotationService extends BaseCrudService
{
    /**
     * @throws CrudException
     */
    public function __construct(
        PDO $pdo,
        private readonly LogService $logService,
        private readonly MailService $mailService
    ) {
        parent::__construct($pdo, "annotations", AnnotationModel::class);
    }

    protected function defineRelations(): void
    {
        $this->addRelation(
            "article",
            new Relation(
                type: Relation::BELONGS_TO,
                relatedTable: "articles",
                foreignKey: "article_id",
                localKey: "id",
                relatedModel: ArticleModel::class
            )
        );
        $this->addRelation(
            "reviewer",
            new Relation(
                type: Relation::BELONGS_TO,
                relatedTable: "utilisateurs",
                foreignKey: "evaluateur_id",
                localKey: "id",
                relatedModel: UserModel::class
            )
        );
    }

    protected function getAllowedColumns(): array
    {
        $model = new AnnotationModel();
        return $model->getAllowedColumns();
    }

    /**
     * @throws CrudException
     */
    protected function validate(array $data): void
    {
        $model = new AnnotationModel();
        $model->validate($data);
    }

    protected function beforeCreate(array $data): array
    {
        if (!isset($data["created_at"])) {
            $data["created_at"] = date("Y-m-d H:i:s");
        }
        return $data;
    }

    protected function beforeUpdate(int|string $id, array $data): array
    {
        // Prevent updating created_at directly
        unset($data["created_at"]);
        return $data;
    }

    protected function afterCreate(int|string $id, array $data): void
    {
        $this->logService->record(
            $data["evaluateur_id"],
            "annotation_created",
            "annotation",
            $id,
            $data
        );

        // Send email to article author
        $annotation = $this->read($id, ["article.author"]); // Read with article and author relation
        if (
            $annotation &&
            $annotation->getRelation("article") &&
            $annotation->getRelation("article")->getRelation("author")
        ) {
            $article = $annotation->getRelation("article");
            $author = $article->getRelation("author");
            $this->mailService->sendEmail(
                [$author->email],
                "Nouvelle annotation sur votre article",
                __DIR__ . "/../../templates/emails/new_annotation.html",
                [
                    "authorName" => $author->name,
                    "articleTitle" => $article->title,
                    "annotationContent" => $annotation->content,
                ]
            );
        }
    }

    protected function afterUpdate(int|string $id, array $data): void
    {
        $this->logService->record(
            $data["evaluateur_id"] ?? null,
            "annotation_updated",
            "annotation",
            $id,
            $data
        );
    }

    protected function afterSoftDelete(array $data): void
    {
        $this->logService->record(
            $data["evaluateur_id"] ?? null,
            "annotation_soft_deleted",
            "annotation",
            $data["id"],
            $data
        );
    }
}

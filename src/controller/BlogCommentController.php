<?php

namespace controller;

use model\BlogComment, controller\ArticleController;

class BlogCommentController
{
    public static function addComment()
    {
        $article_id = $_GET["id"];
        $content = $_POST['content'];
        $user_id = $_SESSION['user_id'] ?? null;
        global $errors, $success_message;
        if (empty($content)) {
            $errors[] = "Comment cannot be empty";
        }
        if (strlen($content) > 1000) {
            $errors[] = "Comment is too long (max 1000 characters)";
        }
        if (!$user_id) {
            header("location: /MABAGNOL-V3/login");
            exit;
        }
        if (empty($errors)) {
            $data = [
                'article_id' => $article_id,
                'user_id' => $user_id,
                'content' => $content
            ];
            $result = BlogComment::addComment($data);
            if ($result) {
                $success_message = 'Comment added successfully';
            } else {
                $errors[] = "Failed to save comment";
            }
        }
        (new ArticleController)->show($article_id, $errors, $success_message);
        header("location: /MABAGNOL-V3/Article/show?id=$article_id");
        exit;
    }
}

<?php

namespace controller;

use model\Article, model\BlogComment, model\ArticlesTag, model\Utilisateur, model\Tag, model\Client;

class ArticleController
{
    public function index()
    {
        include "view/includes/header.php";
        $themes = \model\Theme::all();
        $pageNum = $_GET["page"];
        $limit = 6;
        $articles = Article::paginate($pageNum, $limit);
        $totalArticles = count(Article::all());
        $totalPages = ceil($totalArticles / $limit);
        include "view/public/blogs/blog.php";
    }
    public static function showAll($pageNum) {}


    public function show($errors = null, $success_message = null)
    {
        $articleId = $_GET["id"];
        $article = Article::find($articleId);
        $comments = BlogComment::findByArticle($articleId);
        $tags = ArticlesTag::getTagForArticle($articleId);
        include 'view/public/blogs/blog-article.php';
    }
    public static function myArticles()
    {
        $user = Client::getUserDetails($_SESSION["user_id"]);
        $tags = ArticlesTag::getTagForArticle($articleId);

        $user_id = $_SESSION["user_id"];
        $articles = Article::findByUser($user_id);
        $totalArticles = count($articles);
        include "view/client/blogs/my-articles.php";
    }

    public function showMyArticles()
    {
        $user_email = $_SESSION["user_email"];
        $userId = $_SESSION["user_id"];
        $user = Utilisateur::findByEmail($user_email);
        $articles = Article::findByUser($userId);
        $tags = Tag::all();
        $totalArticles = count($articles);
        include "view/client/blogs/my-articles.php";
    }
}

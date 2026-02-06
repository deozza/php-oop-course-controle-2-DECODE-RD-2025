<?php

namespace App\Controller\Post;
use App\Database\DbConnexion;
use PDO;



class GetPostController {

    public function process($page, $limit)  {
  
    $currentPage = $page;
    $postsPerPage = $limit;
    $offset = ($currentPage - 1) * $postsPerPage;

    $sql = "SELECT posts.id, posts.title, posts.created_at, users.name, users.id as user_id
    FROM posts 
    INNER JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC
    LIMIT 10
    OFFSET $offset;
    ";
    $stmt = DbConnexion::getConnexion()->query($sql);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $posts;
    }
}



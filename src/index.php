<?php
    session_start();

    require_once "./components/header.php";
    require_once "./helpers/app.php";

    $userId = $_SESSION["user_id"] ?? null;

    $isLoggedIn = isset($userId);

    $categories = getAll("categories");

    $getCategories = $_GET["category_id"] ?? [];
    $sort = $_GET["sort"] ?? "";

    $sql = "SELECT posts.post_id, posts.title, posts.description, posts.created_at, posts.updated_at, categories.category_id, categories.name_ro, categories.name_ru, users.user_id, users.login FROM posts INNER JOIN categories ON posts.category_id = categories.category_id INNER JOIN users ON posts.user_id = users.user_id";
    
    if (count($getCategories) > 0)
    {
        $sql .= " WHERE ";

        foreach ($getCategories as $idx => $categoryId)
        {
            $sql .= " categories.category_id = {$categoryId} ";

            if ($idx < count($getCategories) - 1)
            {
                $sql .= " OR ";
            }
        }
    }

    if ($sort !== "")
    {
        switch ($sort)
        {
            case "title_az":
                $sql .= " ORDER BY posts.title";
                break;
            case "title_za":
                $sql .= " ORDER BY posts.title DESC";
                break;
        }
    }

    $posts = getAllBySQL($sql);

    $sortValues = ["all" => "All", "title_az" => "Title A-Z", "title_za" => "Title Z-A"];
?>
<h1>Home feed</h1>
<?php
    if (isset($_SESSION["success_message"]))
    {
        echo "<p>{$_SESSION['success_message']}</p>";
        unset($_SESSION["success_message"]);
    }
?>
<?php
    if ($isLoggedIn):
        echo "<form action='routes/posts.php?action=create' method='POST'>
            <input type='text' name='title' placeholder='Title' required>
            <textarea name='description' placeholder='Description' rows='3' cols='50'></textarea>";

        echo "<select name='category_id'>";

        foreach ($categories as $category):
            echo "<option value='{$category['category_id']}'>{$category['name_ro']}/{$category['name_ru']}</option>";
        endforeach;

        echo "</select>";

        echo "<button type='submit'>Add post</button>
        </form>";
    else:
        echo "<p>Please log in in order to add a post.</p>";
    endif;
?>
<h2>Posts:</h2>
<form method="GET">
    <?php
        foreach ($categories as $category)
        {
            $isSelected = in_array($category['category_id'], $getCategories);
            $checked = $isSelected ? 'checked' : '';

            echo "<input type='checkbox' name='category_id[]' value='{$category['category_id']}' {$checked}> {$category['name_ro']}/{$category['name_ru']}";
        }
    ?>
    <select name="sort">
        <?php
            if ($sort !== "")
            {
                echo "<option value='$sort'>{$sortValues[$sort]}</option>";
            }

            foreach ($sortValues as $key => $sortValue)
            {
                if ($key !== $sort)
                {
                    echo "<option value='{$key}'>{$sortValue}</option>";
                }
            }
        ?>
    </select>
    <button type="submit">Filter & Sort</button>
</form>
<ul>
    <?php
        foreach ($posts as $post)
        {
            echo "<li>
                <p><strong>{$post['title']}</strong></p>
                <p><em>{$post['created_at']}</em></p>
                <div>
                    <span>@{$post['login']}</span>
                    <br />
                    <span>{$post['name_ru']}/{$post['name_ro']}</span> 
                </div>
                <a href='post.php?id={$post['post_id']}'>Details</a>
            </li>";
        }
    ?>
</ul>
<?php include_once("System/DataConfig/feedConfig.php"); ?>

<main class="main">
    <div class="container">
        <h1 class="comfeed">Форма для отзывов</h1>
        <form method="post" enctype="multipart/form-data" autocomplete="on">
            <fieldset class="fieldset">
                <legend class="legend">Ваше мнение очень важно для нас, оставьте свой отзыв:</legend>
                <div class="feedback_">
                    <label for="name">Имя:</label><br>
                    <input type="text" name="firstname" id="name" required placeholder="Введите полное имя"><br>
                    <label for="surname">Фамилия:</label><br>
                    <input type="text" name="surname" id="surname" required placeholder="Введите полную фамилию"><br>
                    <label for="mail">Ваша почта:</label><br>
                    <input type="email" name="email" id="mail" required placeholder="Введите адрес вашей почты"><br>
                    <label for="comment">Ваш отзыв:</label><br>
                    <textarea name="comment" id="comment" required placeholder="Введите текст"></textarea><br>
                    <div class="sub_res_btn">
                        <button class="submit_reset" name="submit_comment" type="submit">Отправить</button>
                        <button class="submit_reset" type="reset">Очистить</button>
                    </div>
                </div>
            </fieldset>
        </form>
        <h2>Ваши отзывы:</h2>
        <?php
            try {
                $stmt = $pdo->query("SELECT * FROM comments ORDER BY created_at DESC");
                $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
                if(count($comments) > 0) :
                    foreach($comments as $comment) :
        ?>
        <div id="commentPanel" class="comPanel">
            <h3><?= htmlspecialchars($comment['firstname']); ?> <?= htmlspecialchars($comment['surname']); ?></h3>
            <p><?= htmlspecialchars($comment['comment']); ?></p>
            <span><?= htmlspecialchars($comment['created_at']) ?></span>
        </div>
        <?php
            endforeach;
            else : echo "<p class='no_comments'>Ого, еще ни одного отзыва! Будьте первым!</p>";
            endif;
            } catch (PDOException $e) {
                echo "<p class='no_comments'>Ошибка загрузки комментариев!</p>" . $e->getMessage();
            }
        ?>
    </div>
    <button class="topBtn">
        ↑
    </button>
<!--    <script src="Src/js/feedback.js"></script>-->
{extends file="main.tpl"}

{block name="content"}
    <a href="javascript:history.back()" class="back-link">← Назад</a>
    
    <article>
        <h1>{$post.title}</h1>
        
        <div class="post-meta">
            <small>👁️ {$post.views} просмотров</small><br>
            <small>📅 {$post.created_at|date_format:"%d.%m.%Y H:i"}</small><br>
            <small>📂 Категории: {$post.category_names}</small>
        </div>
        
        <div class="content">
            {$post.content|nl2br}
        </div>
    </article>
    
    {if $similar_posts}
        <div class="similar-posts">
            <h3>📌 Похожие статьи</h3>
            {foreach $similar_posts as $similar}
                <a href="/blog/post.php?id={$similar.id}">
                    📄 {$similar.title} <small>(👁️ {$similar.views} просмотров)</small>
                </a>
            {/foreach}
        </div>
    {/if}
{/block}
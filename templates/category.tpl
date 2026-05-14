{extends file="main.tpl"}

{block name="content"}
    <a href="/blog/" class="back-link">← На главную</a>
    
    <h2>{$category.name}</h2>
    <p>{$category.description}</p>
    
    <div class="sort-bar">
        <strong>Сортировать:</strong>
        <a href="?id={$category.id}&sort=date&page=1">📅 По дате</a> |
        <a href="?id={$category.id}&sort=views&page=1">👁️ По просмотрам</a>
    </div>
    
    {foreach $posts as $post}
        <div class="post-item">
            <h3><a href="/blog/post.php?id={$post.id}">{$post.title}</a></h3>
            <p>{$post.description}</p>
            <small>👁️ {$post.views} просмотров | 📅 {$post.created_at|date_format:"%d.%m.%Y"}</small>
        </div>
    {foreachelse}
        <p>😕 Нет статей в этой категории</p>
    {/foreach}
    
    {if $total_pages > 1}
        <div class="pagination">
            {for $i=1 to $total_pages}
                <a href="?id={$category.id}&sort={$sort}&page={$i}">{$i}</a>
            {/for}
        </div>
    {/if}
{/block}
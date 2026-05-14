{extends file="main.tpl"}

{block name="content"}
    <h2>📂 Все категории</h2>
    
    {foreach $categories as $category}
        <div class="category">
            <h3>{$category.name}</h3>
            <p>{$category.description}</p>
            
            <div class="recent-posts">
                {foreach $category.recent_posts as $post}
                    <div class="post-preview">
                        <h4><a href="/blog/post.php?id={$post.id}">{$post.title}</a></h4>
                        <p>{$post.description|truncate:100}</p>
                        <small>👁️ {$post.views} просмотров | 📅 {$post.created_at|date_format:"%d.%m.%Y"}</small>
                    </div>
                {foreachelse}
                    <p>😕 В этой категории пока нет статей</p>
                {/foreach}
            </div>
            
            <a href="/blog/category.php?id={$category.id}" class="btn">📖 Все статьи →</a>
        </div>
    {foreachelse}
        <p>😕 Категории не найдены</p>
    {/foreach}
{/block}
{include file="header.tpl"}

<div class="container">
    {foreach $categories as $category}
        <section class="category-section">
            <div class="category-header">
                <h2 class="category-title">{$category.name|upper}</h2>
                <a href="category.php?id={$category.id}" class="view-all-link">View All</a>
            </div>
            
            <div class="posts-grid">
                {foreach $category.posts as $post}
                    <article class="post-card">
                        {if $post.image}
                            <div class="post-image">
                                <img src="/images/{$post.image}" alt="{$post.title|escape}">
                            </div>
                        {/if}
                        <div class="post-content">
                            <h3 class="post-title">{$post.title|escape}</h3>
                            <p class="post-date">{$post.created_at|date_format:"%B %e, %Y"}</p>
                            <p class="post-excerpt">{$post.description|escape}</p>
                            <a href="post.php?id={$post.id}" class="read-more">Читать далее</a>
                        </div>
                    </article>
                {/foreach}
            </div>
        </section>
    {/foreach}
</div>

{include file="footer.tpl"}


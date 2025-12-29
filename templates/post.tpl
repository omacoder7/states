{include file="header.tpl"}

<div class="container">
    <article class="post-full">
        {if $post.image}
            <div class="post-full-image">
                <img src="/images/{$post.image}" alt="{$post.title|escape}">
            </div>
        {/if}
        
        <div class="post-full-header">
            <h1 class="post-full-title">{$post.title|escape}</h1>
            <div class="post-full-meta">
                <span class="post-date">{$post.created_at|date_format:"%B %e, %Y"}</span>
                <span class="post-views">Просмотров: {$post.views}</span>
            </div>
            {if $categories}
                <div class="post-categories">
                    {foreach $categories as $cat}
                        <a href="category.php?id={$cat.id}" class="category-tag">{$cat.name|escape}</a>
                    {/foreach}
                </div>
            {/if}
        </div>

        {if $post.description}
            <p class="post-full-description">{$post.description|escape}</p>
        {/if}

        <div class="post-full-content">
            {$post.content|escape|nl2br}
        </div>
    </article>

    {if $similarPosts}
        <section class="similar-posts">
            <h2 class="similar-posts-title">Похожие статьи</h2>
            <div class="posts-grid">
                {foreach $similarPosts as $similarPost}
                    <article class="post-card">
                        {if $similarPost.image}
                            <div class="post-image">
                                <img src="/images/{$similarPost.image}" alt="{$similarPost.title|escape}">
                            </div>
                        {/if}
                        <div class="post-content">
                            <h3 class="post-title">{$similarPost.title|escape}</h3>
                            <p class="post-date">{$similarPost.created_at|date_format:"%B %e, %Y"}</p>
                            <p class="post-excerpt">{$similarPost.description|escape}</p>
                            <a href="post.php?id={$similarPost.id}" class="read-more">Читать далее</a>
                        </div>
                    </article>
                {/foreach}
            </div>
        </section>
    {/if}
</div>

{include file="footer.tpl"}


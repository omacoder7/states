{include file="header.tpl"}

<div class="container">
    <section class="category-page">
        <div class="category-info">
            <h1 class="category-title-large">{$category.name|upper}</h1>
            {if $category.description}
                <p class="category-description">{$category.description|escape}</p>
            {/if}
        </div>

        <div class="sorting-controls">
            <label for="sort-order">Сортировка:</label>
            <select id="sort-order" onchange="changeSorting()">
                <option value="created_at" {if $orderBy == 'created_at'}selected{/if}>По дате публикации</option>
                <option value="views" {if $orderBy == 'views'}selected{/if}>По количеству просмотров</option>
            </select>
            <select id="sort-dir" onchange="changeSorting()">
                <option value="DESC" {if $orderDir == 'DESC'}selected{/if}>По убыванию</option>
                <option value="ASC" {if $orderDir == 'ASC'}selected{/if}>По возрастанию</option>
            </select>
        </div>

        <div class="posts-list">
            {foreach $posts as $post}
                <article class="post-item">
                    {if $post.image}
                        <div class="post-item-image">
                            <img src="/images/{$post.image}" alt="{$post.title|escape}">
                        </div>
                    {/if}
                    <div class="post-item-content">
                        <h2 class="post-item-title">
                            <a href="post.php?id={$post.id}">{$post.title|escape}</a>
                        </h2>
                        <p class="post-item-meta">
                            <span class="post-date">{$post.created_at|date_format:"%B %e, %Y"}</span>
                            <span class="post-views">Просмотров: {$post.views}</span>
                        </p>
                        <p class="post-item-excerpt">{$post.description|escape}</p>
                        <a href="post.php?id={$post.id}" class="read-more">Читать далее</a>
                    </div>
                </article>
            {/foreach}
        </div>

        {if $totalPages > 1}
            <div class="pagination">
                {if $currentPage > 1}
                    <a href="?id={$category.id}&page={$currentPage - 1}&order={$orderBy}&dir={$orderDir}" class="pagination-link">← Назад</a>
                {/if}
                
                {for $i=1 to $totalPages}
                    {if $i == $currentPage}
                        <span class="pagination-current">{$i}</span>
                    {else}
                        <a href="?id={$category.id}&page={$i}&order={$orderBy}&dir={$orderDir}" class="pagination-link">{$i}</a>
                    {/if}
                {/for}
                
                {if $currentPage < $totalPages}
                    <a href="?id={$category.id}&page={$currentPage + 1}&order={$orderBy}&dir={$orderDir}" class="pagination-link">Вперед →</a>
                {/if}
            </div>
        {/if}
    </section>
</div>

<script>
function changeSorting() {
    const orderBy = document.getElementById('sort-order').value;
    const orderDir = document.getElementById('sort-dir').value;
    const url = new URL(window.location.href);
    url.searchParams.set('order', orderBy);
    url.searchParams.set('dir', orderDir);
    url.searchParams.set('page', '1');
    window.location.href = url.toString();
}
</script>

{include file="footer.tpl"}


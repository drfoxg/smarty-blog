{extends file="layouts/base.tpl"}

{block name="content"}
<div class="container">
    <div class="hero-section">
        <h1>Добро пожаловать в блог</h1>
        <p class="lead">Читайте интересные статьи на различные темы</p>
    </div>

    {if $categories}
        {foreach $categories as $category}
            <section class="category-section">
                <div class="category-header">
                    <div>
                        <h2>
                            <a href="/category/{$category.id}">{$category.name}</a>
                        </h2>
                        {if $category.description}
                            <p class="text-muted">{$category.description}</p>
                        {/if}
                    </div>
                    <a href="/category/{$category.id}" class="btn btn-primary">
                        Все статьи ({$category.post_count})
                    </a>
                </div>

                {if $category.latest_posts}
                    <div class="posts-grid posts-grid--3">
                        {foreach $category.latest_posts as $post}
                            {include file="components/post-card.tpl" post=$post}
                        {/foreach}
                    </div>
                {else}
                    <p class="text-muted">В этой категории пока нет статей.</p>
                {/if}
            </section>
        {/foreach}
    {else}
        <div class="alert alert-warning">
            Категорий пока нет. Запустите сидинг данных.
        </div>
    {/if}
</div>
{/block}

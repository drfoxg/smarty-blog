{extends file="layouts/base.tpl"}

{block name="content"}
<div class="container">
    <div class="category-page-header">
        <h1>{$category.name}</h1>
        {if $category.description}
            <p class="lead">{$category.description}</p>
        {/if}
    </div>

    <div class="sort-controls">
        <span>Сортировать:</span>
        <div class="btn-group">
            <a href="?sort=created_at"
               class="btn {if $sort == 'created_at'}btn-primary{else}btn-outline-primary{/if}">
                <i class="far fa-calendar"></i> По дате
            </a>
            <a href="?sort=views"
               class="btn {if $sort == 'views'}btn-primary{else}btn-outline-primary{/if}">
                <i class="far fa-eye"></i> По просмотрам
            </a>
        </div>
    </div>

    {if $posts}
        <div class="posts-grid posts-grid--2">
            {foreach $posts as $post}
                {include file="components/post-card.tpl" post=$post}
            {/foreach}
        </div>

        {include file="components/pagination.tpl"}
    {else}
        <div class="alert alert-info">
            В этой категории пока нет статей.
        </div>
    {/if}
</div>
{/block}

{if $pagination.totalPages > 1}
<nav class="pagination">
    <ul class="pagination__list">
        {if $pagination.hasPrevious}
            <li>
                <a href="?page={$pagination.previousPage}{if $sort|default:''}&sort={$sort}{/if}"
                   class="page-link">
                    <i class="fas fa-chevron-left"></i> Назад
                </a>
            </li>
        {/if}

        {foreach $pagination.pages as $page}
            <li>
                <a href="?page={$page}{if $sort|default:''}&sort={$sort}{/if}"
                   class="page-link{if $page == $pagination.currentPage} active{/if}">
                    {$page}
                </a>
            </li>
        {/foreach}

        {if $pagination.hasNext}
            <li>
                <a href="?page={$pagination.nextPage}{if $sort|default:''}&sort={$sort}{/if}"
                   class="page-link">
                    Вперёд <i class="fas fa-chevron-right"></i>
                </a>
            </li>
        {/if}
    </ul>
</nav>
{/if}

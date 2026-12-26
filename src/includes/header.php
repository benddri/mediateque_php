<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="w-64 min-h-screen bg-gray-900 text-white p-5">

    <!-- Logo -->
    <h1 class="text-2xl font-bold mb-10">
        📚 Médiathèque
    </h1>

    <!-- Navigation -->
    <nav>

        <ul class="space-y-3">

            <!-- Dashboard -->
            <li>
                <a href="index.php"
                   class="block p-3 rounded-lg
                   <?php echo ($currentPage == 'index.php')
                       ? 'bg-blue-600'
                       : 'hover:bg-gray-700'; ?>">
                    🏠 Dashboard
                </a>
            </li>

            <!-- Catalogue -->
            <li>
                <a href="catalogue.php"
                   class="block p-3 rounded-lg
                   <?php echo ($currentPage == 'catalogue.php')
                       ? 'bg-blue-600'
                       : 'hover:bg-gray-700'; ?>">
                    📖 Catalogue
                </a>
            </li>
            


            <!-- Déconnexion -->
            <li class="pt-8">
                <a href="logout.php"
                   class="block p-3 rounded-lg hover:bg-red-600">
                    🚪 Déconnexion
                </a>
            </li>

        </ul>

    </nav>

</aside>
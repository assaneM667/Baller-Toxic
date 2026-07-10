<!doctype html>
<html lang="fr">
<head>
    <title>Hotel</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-100">
    <header>
    </header>

    <main>
        <div class="container mx-auto pt-5 px-4">

            <?php
                $errors = $viewData['errors'] ?? [];
                $old = $viewData['old'] ?? [];
            ?>

            <?php if(isset($viewData['message'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?= $viewData['message'] ?>
                </div>
            <?php endif; ?>

            <h2 class="text-2xl font-bold mb-4">Ajout d'une reparation</h2>

            <form
                action="http://localhost:8080/reparation/index"
                method="POST"
                class="flex flex-wrap gap-4 shadow-lg p-6 mb-5 bg-white rounded-lg"
            >

                <div class="flex-1 min-w-[200px]">
                    <label for="nom" class="block mb-2 font-medium">Nom du client</label>

                    <input
                        type="text"
                        name="nom"
                        id="nom"
                        value="<?php echo isset($errors['nom']) ? '' : $old['nom'] ?? '' ?>"
                        class="w-full px-3 py-2 border rounded-md <?php echo isset($errors['nom']) ? 'border-red-500' : 'border-gray-300'; ?>"
                    />

                    <small class="text-red-500">
                        <?php echo $errors['nom'] ?? ''; ?>
                    </small>
                </div>

                <div class="flex-1 min-w-[200px]">
                    <label for="plaque_matricuation" class="block mb-2 font-medium">Matricule</label>

                    <input
                        type="text"
                        name="plaque_matricuation"
                        id="plaque_matricuation"
                        value="<?php echo isset($errors['plaque_matricuation']) ? '' : $old['plaque_matricuation'] ?? ''; ?>"
                        class="w-full px-3 py-2 border rounded-md <?php echo isset($errors['plaque_matricuation']) ? 'border-red-500' : 'border-gray-300'; ?>"
                    />

                    <small class="text-red-500">
                        <?php echo $errors['plaque_matricuation'] ?? ''; ?>
                    </small>
                </div>

                <div class="flex-1 min-w-[200px]">
                    <label for="heures_travail" class="block mb-2 font-medium">Heures travail</label>
                    <input
                        type="text"
                        name="heures_travail"
                        id="heures_travail"
                        value="<?php echo isset($errors['heures_travail']) ? '' : $old['heures_travail'] ?? ''; ?>"
                        class="w-full px-3 py-2 border rounded-md <?php echo isset($errors['heures_travail']) ? 'border-red-500' : 'border-gray-300'; ?>"
                    />
                    <small class="text-red-500">
                        <?php echo $errors['heures_travail'] ?? ''; ?>
                    </small>
                </div>

                <div class="flex-1 min-w-[200px]">
                    <label for="type_intervention" class="block mb-2 font-medium">type_intervention</label>
                    <select
                        name="type_intervention"
                        id="type_intervention"
                        class="w-full px-3 py-2 border rounded-md <?php echo isset($errors['type_intervention']) ? 'border-red-500' : 'border-gray-300'; ?>"
                    >
                        <option value="DIAGNOSTIC"
                            <?php echo (($old['type_intervention'] ?? '') === 'DIAGNOSTIC') ? 'selected' : ''; ?>>
                            DIAGNOSTIC
                        </option>

                        <option value="MECANIQUE"
                            <?php echo (($old['type_intervention'] ?? '') === 'MECANIQUE') ? 'selected' : ''; ?>>
                            MECANIQUE
                        </option>

                        <option value="CARROSSERIE"
                            <?php echo (($old['type_intervention'] ?? '') === 'CARROSSERIE') ? 'selected' : ''; ?>>
                            CARROSSERIE
                        </option>
                    </select>

                    <small class="text-red-500">
                        <?php echo $errors['type_intervention'] ?? ''; ?>
                    </small>
                </div>
                <div class="flex items-end">
                    <button
                        type="submit"
                        class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800"
                    >
                        Enregistrer
                    </button>
                </div>
            </form>

            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gray-100 px-6 py-4 border-b">
                    <h3 class="text-xl font-semibold">Liste des reparations</h3>
                </div>

                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-300">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="px-4 py-2 border text-left">ID</th>
                                    <th class="px-4 py-2 border text-left">Nom client</th>
                                    <th class="px-4 py-2 border text-left">N° matricule</th>
                                    <th class="px-4 py-2 border text-left">Heures travail</th>
                                    <th class="px-4 py-2 border text-left">Type</th>
                                    <th class="px-4 py-2 border text-left">Statut</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $reparations = $viewData['data'] ?? [];
                                foreach ($reparations as $reparation):
                                ?>
                                    <tr class="hover:bg-gray-100">
                                        <td class="px-4 py-2 border">
                                            <?php echo $reparation->getId() ?>
                                        </td>
                                        <td class="px-4 py-2 border">
                                            <?php echo $reparation->getNom_client() ?>
                                        </td>
                                        <td class="px-4 py-2 border">
                                            <?php echo $reparation->getPlaque_matriculation() ?>
                                        </td>
                                        <td class="px-4 py-2 border">
                                            <?php echo $reparation->getHeures_travail() ?>
                                        </td>
                                        <td class="px-4 py-2 border">
                                            <?php echo $reparation->getType_intervention() ?>
                                        </td>
                                        <td class="px-4 py-2 border">
                                            <?php echo $reparation->getStatut() ?>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div>
                <form
                    
                action="http://localhost:8080/reparation/index"
                method="POST"
                class="w-2/3 shadow-lg p-6 mt-5 bg-white rounded-lg flex flex-wrap gap-4">
                    <h3 class="w-full text-xl font-semibold">
                        Cloturer Reparation
                    </h3>

                    <div class="flex-1">
                        <label for="id" class="block mb-2 font-medium">
                            Id reparation
                        </label>

                        <input
                            type="text"
                            name="id"
                            id="id"
                            value="<?php echo isset($errors['id']) ? '' : $old['id'] ?? '' ?>"
                            class="w-full px-3 py-2 border rounded-md <?php echo isset($errors['id']) ? 'border-red-500' : 'border-gray-300'; ?>"
                        />
                        

                        <small class="text-red-500">
                            <?php echo $errors['id'] ?? ''; ?>
                        </small>
                    </div>

                    <div class="flex items-end">
                        <button
                            type="submit"
                            name="annul"
                            class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800"
                        >
                            Cloture
                        </button>
                
                </div>
                <div class="flex justify-end mt-4">
                    <div class="bg-green-100 p-4 rounded-lg shadow">
                        <h3 class="font-bold">Chiffre d'affaires :</h3>
                        <p class="text-xl font-bold">
                            <?= number_format($viewData['ca'] ?? 0) ?> FCFA
                        </p>
                    </div>
                </div>

                    
                
                </div>
            </form>
            
            </div>
            

        </div>
    </main>
</body>
 <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
</html>

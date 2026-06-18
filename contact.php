<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yoanna Boutique - Contact</title>
    <link rel="stylesheet" href="./css/css.css">
    <link rel="stylesheet" href="./css/bootstrap-grid.css">
</head>

<body>

<header>
    <?php require __DIR__ . '/includes/header.php'; ?>
</header>

<main class="container">
    <section class="section-card">
        <h1 class="page-title">Nous contacter</h1>

        <form name="fo" method="post" action="./testformulaire2.php" class="form-card contact-grid">
            <fieldset>
                <legend>Vos informations</legend>

                <div>
                    <label for="nom">Votre nom</label>
                    <input type="text" name="nom" id="nom">
                </div>

                <div>
                    <label for="prénom">Votre prénom</label>
                    <input type="text" name="prénom" id="prénom">
                </div>

                <div>
                    <label for="age">Votre âge</label>
                    <input type="text" name="age" id="age">
                </div>

                <div>
                    <label for="adress">Votre adresse</label>
                    <input type="text" id="adress" name="adresse">
                </div>

                <div>
                    <label for="mail">Votre adresse mail</label>
                    <input type="text" id="mail" name="email">
                </div>
            </fieldset>

            <fieldset>
                <legend>Autres</legend>

                <div>
                    <label for="nom2">Autre prénom ?</label>
                    <input type="text" name="nom2" id="nom2">
                </div>

                <div>
                    <label for="naissance">Votre date de naissance</label>
                    <input type="date" name="naissance" id="naissance">
                </div>

                <div>
                    <label for="select">Votre pays</label>
                    <select multiple size="4" id="select" name="pays">
                        <option value="France">France</option>
                        <option value="Japon" selected>Japon</option>
                        <option value="Chine">Chine</option>
                        <option value="Amérique">Amérique</option>
                    </select>
                </div>
            </fieldset>

            <fieldset style="grid-column: 1 / -1;">
                <legend>Un peu plus sur vous</legend>

                <div>
                    <label for="texte">Votre message</label>
                    <textarea name="texte" id="texte" cols="30" rows="8">Un message pour nous ?</textarea>
                </div>

                <div>
                    <p class="muted">Votre civilité ?</p>
                    <label><input type="radio" id="Mr" name="civilité" value="Mr"> Monsieur</label><br>
                    <label><input type="radio" id="Mme" name="civilité" value="Mr"> Madame</label><br>
                    <label><input type="radio" id="Autre" name="civilité" value="Non précisé"> Non précisé</label><br>
                </div>

                <div>
                    <p class="muted">Vos loisirs</p>
                    <label><input type="checkbox" id="loisirs" value="Natation" name="loisir[]"> Natation</label>
                    <label><input type="checkbox" id="loisirs1" value="Tennis" name="loisir[]"> Tennis</label>
                    <label><input type="checkbox" id="loisirs2" value="Autre Sport" name="loisir[]"> Autre sport</label>
                    <label><input type="text" id="loisir" name="loisir[]" placeholder="Autre loisir"></label>
                </div>

                <div class="section-actions">
                    <input type="submit" value="Envoyer">
                    <input type="reset" value="Effacer">
                </div>
            </fieldset>
        </form>
    </section>
</main>

<footer>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</footer>

</body>
</html>


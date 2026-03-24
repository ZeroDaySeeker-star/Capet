<?php
$page_title = "Résultats";
include 'includes/header.php';
?>

<!-- BREADCRUMB -->
    <div class="breadcrumb">
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li>Résultats</li>
        </ul>
    </div>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <h1>Résultats & Réussites</h1>
            <p>L'excellence académique au service de nos élèves</p>
        </div>
    </section>

    <!-- SECTION: STATISTIQUES -->
    <section>
        <div class="container">
            <div class="section-title">
                <h2>Résultats aux Examens 2024</h2>
                <p>Des performances qui témoignent de notre engagement</p>
            </div>
            <div class="grid grid-3">
                <div class="card" style="text-align: center;">
                    <div style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;">📜</div>
                    <h3 style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 0.5rem;">95%</h3>
                    <p style="font-weight: 600; margin-bottom: 0.5rem;">Taux de Réussite</p>
                    <p style="font-size: 0.9rem;">Brevet des Collèges</p>
                </div>
                <div class="card" style="text-align: center;">
                    <div style="font-size: 3rem; color: var(--success-color); margin-bottom: 1rem;">🎓</div>
                    <h3 style="font-size: 2.5rem; color: var(--success-color); margin-bottom: 0.5rem;">92%</h3>
                    <p style="font-weight: 600; margin-bottom: 0.5rem;">Taux de Réussite</p>
                    <p style="font-size: 0.9rem;">Baccalauréat</p>
                </div>
                <div class="card" style="text-align: center;">
                    <div style="font-size: 3rem; color: var(--accent-color); margin-bottom: 1rem;">🌟</div>
                    <h3 style="font-size: 2.5rem; color: var(--accent-color); margin-bottom: 0.5rem;">88%</h3>
                    <p style="font-weight: 600; margin-bottom: 0.5rem;">Mention Bien/Très Bien</p>
                    <p style="font-size: 0.9rem;">Tous examens confondus</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: RÉSULTATS DÉTAILLÉS -->
    <section style="background-color: var(--bg-light);">
        <div class="container">
            <div class="section-title">
                <h2>Résultats par Niveau</h2>
            </div>
            <div class="grid grid-3">
                <div class="card">
                    <h3>Primaire</h3>
                    <p style="margin-bottom: 1rem;">Résultats aux évaluations de fin d'année :</p>
                    <ul style="list-style: disc; margin-left: 1.5rem; line-height: 1.8;">
                        <li><strong>CP1-CP2 :</strong> 98% de réussite</li>
                        <li><strong>CE1-CE2 :</strong> 96% de réussite</li>
                        <li><strong>CM1-CM2 :</strong> 94% de réussite</li>
                    </ul>
                    <p style="margin-top: 1rem; font-size: 0.9rem; color: var(--text-light);">
                        Nos élèves du primaire démontrent une excellente maîtrise des fondamentaux.
                    </p>
                </div>
                <div class="card">
                    <h3>Collège</h3>
                    <p style="margin-bottom: 1rem;">Résultats au Brevet des Collèges :</p>
                    <ul style="list-style: disc; margin-left: 1.5rem; line-height: 1.8;">
                        <li><strong>Taux de réussite :</strong> 95%</li>
                        <li><strong>Mention Très Bien :</strong> 25%</li>
                        <li><strong>Mention Bien :</strong> 35%</li>
                        <li><strong>Mention Assez Bien :</strong> 25%</li>
                    </ul>
                    <p style="margin-top: 1rem; font-size: 0.9rem; color: var(--text-light);">
                        Des résultats qui témoignent de la qualité de notre enseignement au collège.
                    </p>
                </div>
                <div class="card">
                    <h3>Lycée</h3>
                    <p style="margin-bottom: 1rem;">Résultats au Baccalauréat :</p>
                    <ul style="list-style: disc; margin-left: 1.5rem; line-height: 1.8;">
                        <li><strong>Taux de réussite :</strong> 92%</li>
                        <li><strong>Mention Très Bien :</strong> 20%</li>
                        <li><strong>Mention Bien :</strong> 30%</li>
                        <li><strong>Mention Assez Bien :</strong> 28%</li>
                    </ul>
                    <p style="margin-top: 1rem; font-size: 0.9rem; color: var(--text-light);">
                        Nos lycéens sont bien préparés pour l'enseignement supérieur.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: PALMARÈS -->
    <section>
        <div class="container">
            <div class="section-title">
                <h2>Palmarès des Lauréats 2024</h2>
                <p>Félicitations à tous nos élèves méritants</p>
            </div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Nom et Prénom</th>
                            <th>Niveau</th>
                            <th>Examen</th>
                            <th>Mention</th>
                            <th>Moyenne</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Koffi Amélie</td>
                            <td>Terminale</td>
                            <td>BAC Série C</td>
                            <td>Très Bien</td>
                            <td>17.5/20</td>
                        </tr>
                        <tr>
                            <td>Adjovi Kossi</td>
                            <td>Terminale</td>
                            <td>BAC Série D</td>
                            <td>Très Bien</td>
                            <td>17.2/20</td>
                        </tr>
                        <tr>
                            <td>Mawuli Aya</td>
                            <td>3ème</td>
                            <td>Brevet</td>
                            <td>Très Bien</td>
                            <td>18.0/20</td>
                        </tr>
                        <tr>
                            <td>Kodjo Mensah</td>
                            <td>Terminale</td>
                            <td>BAC Série A</td>
                            <td>Bien</td>
                            <td>15.8/20</td>
                        </tr>
                        <tr>
                            <td>Akossiwa Sarah</td>
                            <td>3ème</td>
                            <td>Brevet</td>
                            <td>Bien</td>
                            <td>15.5/20</td>
                        </tr>
                        <tr>
                            <td>Kouassi David</td>
                            <td>Terminale</td>
                            <td>BAC Série C</td>
                            <td>Bien</td>
                            <td>15.3/20</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 2rem; text-align: center;">
                <p style="font-size: 0.9rem; color: var(--text-light);">
                    <em>Note : Les noms et résultats ci-dessus sont des exemples. Dans un projet réel, vous remplaceriez
                        ces données par les vraies informations de vos élèves.</em>
                </p>
            </div>
        </div>
    </section>

    <!-- SECTION: TÉMOIGNAGES -->
    <section style="background-color: var(--bg-light);">
        <div class="container">
            <div class="section-title">
                <h2>Témoignages de Réussite</h2>
            </div>
            <div class="grid grid-2">
                <div class="card">
                    <p style="font-style: italic; line-height: 1.8; margin-bottom: 1rem;">
                        "Grâce à l'encadrement de qualité au CAPET, j'ai pu obtenir mon BAC avec mention Très Bien. Les
                        enseignants sont dévoués et l'ambiance est propice à l'apprentissage."
                    </p>
                    <p style="font-weight: 600; color: var(--primary-color);">— Koffi Amélie, Lauréate BAC 2024</p>
                </div>
                <div class="card">
                    <p style="font-style: italic; line-height: 1.8; margin-bottom: 1rem;">
                        "Le CAPET m'a donné les bases solides pour réussir. L'équipe pédagogique m'a accompagné tout au
                        long de mon parcours et m'a aidé à développer mon potentiel."
                    </p>
                    <p style="font-weight: 600; color: var(--primary-color);">— Adjovi Kossi, Lauréat BAC 2024</p>
                </div>
                <div class="card">
                    <p style="font-style: italic; line-height: 1.8; margin-bottom: 1rem;">
                        "En tant que parent, je suis très satisfait des résultats de mon enfant. Le CAPET offre un
                        enseignement de qualité et un suivi personnalisé."
                    </p>
                    <p style="font-weight: 600; color: var(--primary-color);">— Parent d'élève</p>
                </div>
                <div class="card">
                    <p style="font-style: italic; line-height: 1.8; margin-bottom: 1rem;">
                        "Les méthodes d'enseignement au CAPET sont modernes et efficaces. J'ai pu progresser rapidement
                        et obtenir d'excellents résultats."
                    </p>
                    <p style="font-weight: 600; color: var(--primary-color);">— Mawuli Aya, Lauréate Brevet 2024</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: ENGAGEMENT -->
    <section>
        <div class="container">
            <div class="text-center" style="max-width: 800px; margin: 0 auto;">
                <h2>Notre Engagement</h2>
                <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 2rem;">
                    Ces résultats sont le fruit d'un travail collectif : celui de nos élèves, de notre équipe
                    pédagogique et du soutien des parents. Nous nous engageons à maintenir et à améliorer ces
                    performances pour offrir à chaque élève les meilleures chances de réussite.
                </p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="admission.php" class="btn btn-primary">Inscrire mon enfant</a>
                    <a href="contact.php" class="btn btn-secondary">Nous contacter</a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

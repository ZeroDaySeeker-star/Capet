<?php
require_once 'config/config.php';
$page_title = "Niveaux";
include 'includes/header.php';
?>



    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <h1>Niveaux & Classes</h1>
            <p>Un parcours éducatif complet du primaire au lycée</p>
        </div>
    </section>

    <!-- SECTION: MATERNELLE -->
    <section id="maternelle" style="background-color: var(--bg-light);">
        <div class="container">
            <div class="section-title">
                <h2>École Maternelle</h2>
                <p>Éveil, socialisation et premiers apprentissages</p>
            </div>
            <div class="grid grid-2" style="max-width: 800px; margin: 0 auto;">
                <div class="card">
                    <h3>Maternelle 1</h3>
                    <p>Découverte du monde et socialisation en douceur.</p>
                </div>
                <div class="card">
                    <h3>Maternelle 2</h3>
                    <p>Préparation à la lecture et à l'écriture pour le passage en Primaire.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: PRIMAIRE -->
    <section id="primaire">
        <div class="container">
            <div class="section-title">
                <h2>École Primaire</h2>
                <p>De la CP1 au CM2 - Les fondations de l'apprentissage</p>
            </div>
            <div class="grid grid-3">
                <div class="card">
                    <h3>CP1 - CP2</h3>
                    <p><strong>Cours Préparatoire</strong></p>
                    <p>Première étape de l'apprentissage scolaire où les enfants découvrent :</p>
                    <ul style="list-style: disc; margin-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                        <li>Les bases de la lecture et de l'écriture</li>
                        <li>Les nombres et les opérations de base</li>
                        <li>La socialisation et la vie en groupe</li>
                    </ul>
                </div>
                <div class="card">
                    <h3>CE1 - CE2</h3>
                    <p><strong>Cours Élémentaire</strong></p>
                    <p>Consolidation des acquis et développement des compétences :</p>
                    <ul style="list-style: disc; margin-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                        <li>Maîtrise de la lecture et de l'écriture</li>
                        <li>Calcul mental et résolution de problèmes</li>
                        <li>Découverte du monde et des sciences</li>
                    </ul>
                </div>
                <div class="card">
                    <h3>CM1 - CM2</h3>
                    <p><strong>Cours Moyen</strong></p>
                    <p>Préparation à l'entrée au collège :</p>
                    <ul style="list-style: disc; margin-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                        <li>Approfondissement des matières fondamentales</li>
                        <li>Développement de l'autonomie</li>
                        <li>Préparation au passage en 6ème</li>
                    </ul>
                </div>
            </div>
            <div style="margin-top: 2rem; text-align: center;">
                <a href="admission" class="btn btn-primary">Inscrire mon enfant en primaire</a>
            </div>
        </div>
    </section>

    <!-- SECTION: COLLÈGE -->
    <section id="college" style="background-color: var(--bg-light);">
        <div class="container">
            <div class="section-title">
                <h2>Collège</h2>
                <p>De la 6ème à la 3ème - Consolidation et approfondissement</p>
            </div>
            <div class="grid grid-4">
                <div class="card">
                    <h3>6ème</h3>
                    <p><strong>Classe d'adaptation</strong></p>
                    <p>Transition entre le primaire et le collège :</p>
                    <ul
                        style="list-style: disc; margin-left: 1.5rem; margin-top: 1rem; line-height: 1.8; font-size: 0.9rem;">
                        <li>Adaptation à l'organisation du collège</li>
                        <li>Découverte de nouvelles matières</li>
                        <li>Développement de l'autonomie</li>
                    </ul>
                </div>
                <div class="card">
                    <h3>5ème</h3>
                    <p><strong>Classe de consolidation</strong></p>
                    <p>Approfondissement des connaissances :</p>
                    <ul
                        style="list-style: disc; margin-left: 1.5rem; margin-top: 1rem; line-height: 1.8; font-size: 0.9rem;">
                        <li>Renforcement des bases</li>
                        <li>Développement de la méthode de travail</li>
                        <li>Introduction de nouvelles notions</li>
                    </ul>
                </div>
                <div class="card">
                    <h3>4ème</h3>
                    <p><strong>Classe d'approfondissement</strong></p>
                    <p>Approfondissement et diversification :</p>
                    <ul
                        style="list-style: disc; margin-left: 1.5rem; margin-top: 1rem; line-height: 1.8; font-size: 0.9rem;">
                        <li>Approfondissement des programmes</li>
                        <li>Début de réflexion sur l'orientation</li>
                        <li>Préparation à la 3ème</li>
                    </ul>
                </div>
                <div class="card">
                    <h3>3ème</h3>
                    <p><strong>Classe d'orientation</strong></p>
                    <p>Préparation au Brevet et à l'orientation :</p>
                    <ul
                        style="list-style: disc; margin-left: 1.5rem; margin-top: 1rem; line-height: 1.8; font-size: 0.9rem;">
                        <li>Préparation au Brevet des Collèges</li>
                        <li>Choix d'orientation (lycée général ou technique)</li>
                        <li>Stage en entreprise (selon programme)</li>
                    </ul>
                </div>
            </div>
            <div style="margin-top: 2rem; text-align: center;">
                <a href="admission" class="btn btn-primary">Inscrire mon enfant au collège</a>
            </div>
        </div>
    </section>

    <!-- SECTION: LYCÉE -->
    <section id="lycee">
        <div class="container">
            <div class="section-title">
                <h2>Lycée</h2>
                <p>De la 2nde à la Terminale - Préparation aux examens et à l'enseignement supérieur</p>
            </div>
            <div class="grid grid-3">
                <div class="card">
                    <h3>2nde</h3>
                    <p><strong>Classe de détermination</strong></p>
                    <p>Découverte et choix de filière :</p>
                    <ul style="list-style: disc; margin-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                        <li>Enseignements communs à tous</li>
                        <li>Découverte des différentes filières</li>
                        <li>Choix d'orientation en fin d'année</li>
                        <li>Préparation à la spécialisation</li>
                    </ul>
                </div>
                <div class="card">
                    <h3>1ère</h3>
                    <p><strong>Classe de spécialisation</strong></p>
                    <p>Approfondissement dans la filière choisie :</p>
                    <ul style="list-style: disc; margin-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                        <li>Enseignements de spécialité</li>
                        <li>Préparation aux épreuves anticipées</li>
                        <li>Développement de l'autonomie</li>
                        <li>Préparation au BAC</li>
                    </ul>
                </div>
                <div class="card">
                    <h3>Terminale</h3>
                    <p><strong>Classe d'examen</strong></p>
                    <p>Préparation finale au BAC :</p>
                    <ul style="list-style: disc; margin-left: 1.5rem; margin-top: 1rem; line-height: 1.8;">
                        <li>Préparation intensive au BAC</li>
                        <li>Orientation post-bac</li>
                        <li>Préparation à l'enseignement supérieur</li>
                        <li>Projets personnels encadrés</li>
                    </ul>
                </div>
            </div>

            <!-- FILIÈRES LYCÉE -->
            <div style="margin-top: 4rem;">
                <div class="card" style="max-width: 1000px; margin: 0 auto; text-align: left;">
                    <h3 style="text-align: center; margin-bottom: 2rem; color: var(--primary-color);">Filières Disponibles au Lycée</h3>
                    <div class="grid grid-3" style="gap: 2rem;">
                        <div>
                            <h4 style="color: var(--secondary-color); font-size: 1.1rem; margin-bottom: 1rem; border-bottom: 2px solid var(--secondary-color); padding-bottom: 0.5rem;">Séries Générales</h4>
                            <ul style="list-style: none; padding: 0;">
                                <li style="margin-bottom: 0.5rem;"><strong>C</strong> : Sciences, Mathématiques, Physique</li>
                                <li><strong>D</strong> : Sciences Expérimentales</li>
                            </ul>
                        </div>
                        <div>
                            <h4 style="color: var(--secondary-color); font-size: 1.1rem; margin-bottom: 1rem; border-bottom: 2px solid var(--secondary-color); padding-bottom: 0.5rem;">Séries Tertiaires</h4>
                            <ul style="list-style: none; padding: 0;">
                                <li style="margin-bottom: 0.75rem;"><strong>G1</strong> : Assistance Administrative et Secrétariat</li>
                                <li style="margin-bottom: 0.75rem;"><strong>G2</strong> : Comptabilité</li>
                                <li><strong>G3</strong> : Commerce et Gestion d'Entreprises</li>
                            </ul>
                        </div>
                        <div>
                            <h4 style="color: var(--secondary-color); font-size: 1.1rem; margin-bottom: 1rem; border-bottom: 2px solid var(--secondary-color); padding-bottom: 0.5rem;">Séries Industrielles</h4>
                            <ul style="list-style: none; padding: 0; font-size: 0.95rem;">
                                <li style="margin-bottom: 0.5rem;"><strong>E</strong> : Mécanique générale</li>
                                <li style="margin-bottom: 0.5rem;"><strong>F1</strong> : Construction mécanique</li>
                                <li style="margin-bottom: 0.5rem;"><strong>F3</strong> : Electrotechnique</li>
                                <li style="margin-bottom: 0.5rem;"><strong>F4</strong> : Génie civil</li>
                                <li><strong>Ti/1</strong> : Chaudronnerie, Tuyauterie</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION: CAP -->
            <div style="margin-top: 3rem;">
                <div class="card" style="max-width: 800px; margin: 0 auto; border-left: 4px solid #6d28d9;">
                    <h3 style="color: #6d28d9; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="font-size: 1.5rem;">🔧</span> 
                        Certificat d'Aptitude Professionnelle (C.A.P)
                    </h3>
                    <div class="grid grid-2" style="gap: 1.5rem;">
                        <ul style="list-style: none; padding: 0; line-height: 2;">
                            <li>✅ Electricité d'équipement</li>
                            <li>✅ Maçonnerie carrelage</li>
                            <li>✅ Mécanique générale</li>
                        </ul>
                        <ul style="list-style: none; padding: 0; line-height: 2;">
                            <li>✅ Chaudronnerie</li>
                            <li>✅ Plomberie</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Ajout de la Formation Modulaire ici selon la demande -->
            <div style="margin-top: 2rem;">
                <div class="card card-hover" style="max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; text-align: center; border-radius: 12px;">
                    <div style="background: rgba(239, 68, 68, 0.1); width: 64px; height: 64px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin-bottom: 1.5rem;">
                        💻
                    </div>
                    <h3 style="color: var(--text-dark); font-size: 1.5rem; margin-bottom: 0.5rem; font-weight: 700;">Nos Modules Disponibles</h3>
                    <p style="font-weight: 600; color: #b91c1c; margin-bottom: 1rem;">Formation modulaire</p>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem; line-height: 1.6;">Des formations professionnelles ciblées pour une insertion rapide.</p>
                    <div class="grid grid-2" style="gap: 1.5rem; width: 100%; text-align: left; margin-bottom: 2rem;">
                        <ul style="list-style: none; padding: 0; line-height: 2;">
                            <li>✅ Froid et climatisation</li>
                            <li>✅ Rebobinage électrique</li>
                            <li>✅ Energies Renouvelables</li>
                        </ul>
                        <ul style="list-style: none; padding: 0; line-height: 2;">
                            <li>✅ Agropastoral</li>
                            <li>✅ Domotique et Informatique</li>
                        </ul>
                    </div>
                    <a href="programs" class="btn btn-primary" style="padding: 0.75rem 2.5rem; border-radius: 9999px;">En savoir plus sur nos modules</a>
                </div>
            </div>

            <div style="margin-top: 3rem; text-align: center;">
                <a href="admission" class="btn btn-primary">Inscrire mon enfant au lycée ou en formation</a>
            </div>
        </div>
    </section>

    <!-- SECTION: TABLEAU RÉCAPITULATIF -->
    <section style="background-color: var(--bg-light);">
        <div class="container">
            <div class="section-title">
                <h2>Récapitulatif de notre offre de formation</h2>
            </div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Niveau</th>
                            <th>Filières / Séries</th>
                            <th>Objectif Principal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong style="color: #be185d;">Maternelle</strong></td>
                            <td>Maternelle 1, Maternelle 2</td>
                            <td>Éveil et socialisation</td>
                        </tr>
                        <tr>
                            <td><strong>Primaire</strong></td>
                            <td>CP1, CP2, CE1, CE2, CM1, CM2</td>
                            <td>Bases fondamentales</td>
                        </tr>
                        <tr>
                            <td><strong>Collège</strong></td>
                            <td>6ème, 5ème, 4ème, 3ème</td>
                            <td>Préparation au Brevet</td>
                        </tr>
                        <tr>
                            <td><strong>Lycée</strong></td>
                            <td>Générales (C, D)<br>Tertiaires (G1, G2, G3)<br>Industrielles (E, F1, F3, F4, Ti/1)</td>
                            <td>Préparation au BAC</td>
                        </tr>
                        <tr>
                            <td><strong style="color: #6d28d9;">C.A.P.</strong></td>
                            <td>Electricité, Maçonnerie, Mécanique, Chaudronnerie, Plomberie</td>
                            <td>Certificat d'Aptitude Professionnelle</td>
                        </tr>
                        <tr>
                            <td><strong style="color: var(--primary-color);">Formation Modulaire</strong></td>
                            <td>Froid, Rebobinage, Energies Renouvelables, Informatique...</td>
                            <td>Montée en compétences rapide</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- SECTION: CTA -->
    <section>
        <div class="container">
            <div class="text-center" style="max-width: 700px; margin: 0 auto;">
                <h2>Prêt à inscrire votre enfant ?</h2>
                <p style="font-size: 1.1rem; margin-bottom: 2rem;">Remplissez notre formulaire d'inscription en ligne ou
                    contactez-nous pour plus d'informations.</p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="admission" class="btn btn-primary">Formulaire d'inscription</a>
                    <a href="contact" class="btn btn-secondary">Nous contacter</a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

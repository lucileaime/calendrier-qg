/* Programme de l'appli du QG des indép'. Une semaine = 3 conseils (com, prospection, vente).
   "debut" = lundi où la semaine se débloque (format AAAA-MM-JJ). */
window.QG_PROGRAMME = {
  mois: "Janvier 2027",
  theme: "Trouver tes premiers clients de l'année",
  intro: "Ce mois-ci, on va chercher les clients là où ils sont déjà : dans ton réseau, chez tes anciens clients et autour de ton métier.",
  semaines: [
    {
      debut: "2027-01-04",
      titre: "Commence par ceux qui te connaissent",
      conseils: [
        {
          id: "s1-com", cat: "Com", duree: "30 min",
          titre: "Dis que tu es disponible en janvier",
          pourquoi: "Ton entourage ne sait pas toujours que tu as de la place. Tant que tu ne le dis pas, personne ne pense à toi.",
          etapes: [
            "Écris un post ou une story : ce que tu proposes, pour qui, et quand tu as de la place.",
            "Termine par une seule façon de te contacter (message privé, téléphone ou lien).",
            "Publie-le avant vendredi."
          ]
        },
        {
          id: "s1-prospection", cat: "Prospection", duree: "45 min",
          titre: "Ressors les « plus tard »",
          pourquoi: "Les personnes qui t'ont dit « pas maintenant » l'an dernier sont souvent prêtes en janvier.",
          etapes: [
            "Liste 10 personnes : devis non signés, demandes restées sans suite, contacts croisés en salon ou en réseau.",
            "Ajoute-les dans ton pipe, colonne « À contacter ».",
            "Envoie un message simple à 3 d'entre elles cette semaine : prends des nouvelles et demande où en est leur projet."
          ]
        },
        {
          id: "s1-vente", cat: "Vente", duree: "30 min",
          titre: "Recontacte 3 anciens clients",
          pourquoi: "Un client qui t'a déjà fait confiance revient plus facilement qu'un inconnu ne se décide.",
          etapes: [
            "Choisis 3 anciens clients contents de ton travail.",
            "Envoie-leur un message personnel : demande comment ça va depuis votre dernière collaboration.",
            "Propose la suite logique de ce que tu as fait pour eux (entretien, nouvelle commande, étape suivante)."
          ]
        }
      ]
    },
    {
      debut: "2027-01-11",
      titre: "Rends-toi facile à trouver et à recommander",
      conseils: [
        {
          id: "s2-com", cat: "Com", duree: "20 min",
          titre: "Remets ta fiche Google à jour",
          pourquoi: "Beaucoup de clients te découvrent en tapant ton métier et ta ville. Une fiche vivante inspire confiance.",
          etapes: [
            "Ajoute 3 photos récentes de ton travail ou de ton lieu.",
            "Publie une actualité : ce que tu proposes en janvier.",
            "Vérifie tes horaires et ton numéro. Le guide « Ta fiche Google qui fait venir des clients » t'aide pas à pas."
          ],
          lien: { texte: "Ouvrir le guide fiche Google", url: "https://qgdesindep.fr/wp-content/uploads/2026/12/guide-fiche-google.pdf" }
        },
        {
          id: "s2-prospection", cat: "Prospection", duree: "20 min",
          titre: "Demande 2 recommandations",
          pourquoi: "Un client content recommande volontiers, à condition qu'on le lui demande et qu'on lui facilite la tâche.",
          etapes: [
            "Choisis 2 clients satisfaits.",
            "Demande-leur s'ils connaissent quelqu'un à qui ton travail pourrait servir.",
            "Joins une phrase prête à transférer : qui tu es, ce que tu fais, comment te joindre."
          ]
        },
        {
          id: "s2-vente", cat: "Vente", duree: "30 min",
          titre: "Prépare ta réponse à « c'est combien ? »",
          pourquoi: "Un prix lâché seul fait fuir. Un prix expliqué, avec une prochaine étape, fait avancer la discussion.",
          etapes: [
            "Écris ta réponse type : ton prix, ce qui est inclus, et ce qui fait la différence.",
            "Ajoute une prochaine étape claire : un appel, un rendez-vous ou une date de démarrage.",
            "Garde-la dans les notes de ton téléphone pour l'envoyer en un clic."
          ]
        }
      ]
    },
    {
      debut: "2027-01-18",
      titre: "Va chercher les clients là où ils sont",
      conseils: [
        {
          id: "s3-com", cat: "Com", duree: "30 min",
          titre: "Montre un résultat concret",
          pourquoi: "Un exemple réel convainc plus qu'une liste de services.",
          etapes: [
            "Choisis une réalisation récente : un avant/après, un projet terminé, un client aidé.",
            "Raconte-la en 3 temps : la situation de départ, ce que tu as fait, le résultat.",
            "Publie-la, avec l'accord de ton client si tu le cites."
          ]
        },
        {
          id: "s3-prospection", cat: "Prospection", duree: "45 min",
          titre: "Trouve ceux qui ont déjà tes clients",
          pourquoi: "Un professionnel qui travaille avec la même clientèle que toi peut t'envoyer des clients chaque mois.",
          etapes: [
            "Liste 5 métiers complémentaires au tien (ceux que tes clients voient avant ou après toi).",
            "Trouve un professionnel près de chez toi pour 2 de ces métiers. L'annuaire du QG peut t'aider.",
            "Contacte-les pour vous présenter et voir comment vous recommander l'un l'autre."
          ],
          lien: { texte: "Ouvrir l'annuaire", url: "https://qgdesindep.fr/annuaire/" }
        },
        {
          id: "s3-vente", cat: "Vente", duree: "30 min",
          titre: "Relance tes devis sans réponse",
          pourquoi: "Un devis sans réponse n'est pas un refus. Souvent, la personne a juste oublié ou attend un signe.",
          etapes: [
            "Liste tous les devis envoyés sans réponse depuis plus de 7 jours.",
            "Relance chacun avec une question simple : « Est-ce que ce projet est toujours d'actualité pour toi ? »",
            "Note les réponses dans ton pipe."
          ]
        }
      ]
    },
    {
      debut: "2027-01-25",
      titre: "Transforme et garde ce qui marche",
      conseils: [
        {
          id: "s4-com", cat: "Com", duree: "30 min",
          titre: "Réponds à la question qu'on te pose le plus",
          pourquoi: "Si une question revient souvent, d'autres clients se la posent sans oser te la poser.",
          etapes: [
            "Note la question qu'on te pose le plus souvent.",
            "Réponds-y simplement, avec un exemple concret.",
            "Publie ta réponse en post, en story ou sur ta fiche Google."
          ]
        },
        {
          id: "s4-prospection", cat: "Prospection", duree: "15 min",
          titre: "Fais-toi connaître des autres membres",
          pourquoi: "Les membres du QG sont aussi ton réseau : plus ils te connaissent, plus ils pensent à toi.",
          etapes: [
            "Présente-toi dans l'espace d'entraide : ton métier, ta ville, le client idéal que tu cherches.",
            "Complète ta fiche dans l'annuaire.",
            "Recommande un autre membre à quelqu'un de ton entourage."
          ],
          lien: { texte: "Aller dans l'espace membres", url: "https://qgdesindep.fr/membres/" }
        },
        {
          id: "s4-vente", cat: "Vente", duree: "20 min",
          titre: "Fais le bilan de ton mois",
          pourquoi: "Savoir d'où viennent tes clients te permet de miser juste en février.",
          etapes: [
            "Ouvre ton pipe : compte tes contacts, tes discussions en cours et tes clients signés.",
            "Repère l'action de janvier qui t'a apporté le plus de réponses.",
            "Choisis-la comme action prioritaire pour février."
          ]
        }
      ]
    }
  ]
};

/* Case bonus : actions en plus, surtout prospection et vente, tirées au hasard quand les 3 conseils de la semaine sont cochés */
window.QG_BONUS = [
  { id: "b1", cat: "Prospection", duree: "15 min", titre: "Un message à un ancien contact", etapes: ["Ouvre tes messages ou tes e-mails d’il y a 6 mois.", "Choisis une personne avec qui tu avais échangé sans suite.", "Envoie-lui un message simple pour prendre des nouvelles."] },
  { id: "b2", cat: "Vente", duree: "10 min", titre: "Relance un devis", etapes: ["Choisis un devis envoyé sans réponse.", "Relance avec une question fermée : « Tu veux qu’on bloque une date ? »", "Note la réponse dans ton pipe."] },
  { id: "b3", cat: "Prospection", duree: "20 min", titre: "Commente 5 publications de clients potentiels", etapes: ["Trouve 5 personnes qui pourraient avoir besoin de toi sur Instagram, LinkedIn ou Facebook.", "Laisse un commentaire utile et sincère sur leur dernière publication.", "Ajoute les plus intéressantes dans ton pipe."] },
  { id: "b4", cat: "Vente", duree: "15 min", titre: "Demande un avis Google", etapes: ["Choisis un client content de ton travail.", "Envoie-lui le lien direct vers ton avis Google.", "Remercie-le quand il l’a laissé."] },
  { id: "b5", cat: "Prospection", duree: "20 min", titre: "Présente-toi à un voisin de métier", etapes: ["Pense à un professionnel près de chez toi qui a les mêmes clients que toi.", "Envoie-lui un message ou passe le voir pour te présenter.", "Propose de vous recommander l’un l’autre."] },
  { id: "b6", cat: "Vente", duree: "20 min", titre: "Crée une offre de lancement de l’année", etapes: ["Choisis une prestation ou un produit que tu veux vendre ce mois-ci.", "Ajoute un petit plus, limité dans le temps ou en nombre.", "Envoie-la à 3 personnes de ton pipe."] },
  { id: "b7", cat: "Prospection", duree: "15 min", titre: "Rejoins un groupe où sont tes clients", etapes: ["Cherche un groupe local ou un réseau où se trouvent tes clients.", "Rejoins-le et lis les dernières discussions.", "Réponds à une question en apportant ton expertise."] },
  { id: "b8", cat: "Vente", duree: "15 min", titre: "Appelle au lieu d’écrire", etapes: ["Choisis une personne en discussion dans ton pipe.", "Appelle-la plutôt que d’envoyer un énième message.", "Termine l’appel par une prochaine étape claire."] },
  { id: "b9", cat: "Prospection", duree: "10 min", titre: "Ajoute 3 contacts à ton pipe", etapes: ["Pense à 3 personnes qui pourraient avoir besoin de toi cette année.", "Ajoute-les dans ton pipe, colonne « À contacter ».", "Choisis celle que tu contactes en premier."] },
  { id: "b10", cat: "Vente", duree: "20 min", titre: "Propose la suite à un client actuel", etapes: ["Choisis un client avec qui tu travailles en ce moment.", "Réfléchis à ce dont il aura besoin après.", "Propose-le-lui avant la fin de votre mission."] },
  { id: "b11", cat: "Prospection", duree: "15 min", titre: "Partage ta fiche du QG", etapes: ["Ouvre ta fiche dans l’annuaire du QG.", "Partage-la en story ou dans un message à ton réseau.", "Ajoute une phrase sur le client que tu cherches ce mois-ci."] },
  { id: "b12", cat: "Vente", duree: "15 min", titre: "Raconte un client satisfait", etapes: ["Choisis un client content, avec son accord.", "Raconte en quelques lignes son besoin et ce que tu as fait.", "Publie-le ou envoie-le à un prospect qui a le même besoin."] },
  { id: "b13", cat: "Prospection", duree: "20 min", titre: "Prépare ta présentation en 30 secondes", etapes: ["Écris en 3 phrases : ce que tu fais, pour qui, et le résultat que tu apportes.", "Dis-la à voix haute jusqu’à ce qu’elle sonne naturelle.", "Utilise-la à ton prochain rendez-vous ou événement."] },
  { id: "b14", cat: "Vente", duree: "10 min", titre: "Fais un point sur ton pipe", etapes: ["Ouvre ton pipe.", "Fais avancer au moins un contact d’une colonne.", "Note la prochaine action pour chaque personne « En discussion »."] },
  { id: "b15", cat: "Com", duree: "15 min", titre: "Montre les coulisses de ton travail", etapes: ["Prends une photo ou une vidéo de toi en train de travailler.", "Explique en une phrase ce que tu fais et pour qui.", "Publie-la en story avec un moyen de te contacter."] },
  { id: "b16", cat: "Prospection", duree: "15 min", titre: "Recommande un membre du QG", etapes: ["Ouvre l’annuaire du QG.", "Choisis un membre dont le travail peut servir à quelqu’un de ton entourage.", "Mets-les en relation. Les recommandations reviennent souvent."] }
];

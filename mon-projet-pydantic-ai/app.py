
import streamlit as st
from pydantic import BaseModel
from pydantic_ai import Agent      #On importe Agent de Pydantic AI.C’est lui qui va communiquer avec le modèle d’IA et générer la recette.
from dotenv import load_dotenv

# Charge la clé API
load_dotenv()



# Structure de sortie

#l’IA est obligée de répondre dans ce format structuré
class Recette(BaseModel):
    nom: str
    ingredients: list[str]
    etapes: list[str]

# Agent Pydantic Ai
agent = Agent(
    'groq:llama-3.3-70b-versatile',
    output_type=Recette,      #La réponse doit respecter la structure de la classe Recette
    instructions="Tu es un chef cuisinier expert. Génère des recettes claires et détaillées."#rôle donné à l’IA
)

# Interface Streamlit
st.set_page_config(page_title="Générateur de Recettes")#titre de la page

st.title(" Générateur de Recettes")
st.write("**Propulsé par Pydantic AI + Groq**")
st.divider()#ajoute une ligne horizontale (séparateur)

# Input utilisateur
plat = st.text_input(            #Champ de saisie utilisateur
    "Quel plat voulez-vous cuisiner ?",
    placeholder="Ex: pâtes carbonara, pizza, tajine...",
    value="pâtes carbonara"
)

# Bouton de génération
if st.button(" Générer la recette", type="primary", use_container_width=True):  #Si le bouton est cliqué, alors exécute le code en dessous
    if plat:
        with st.spinner("L'IA génère votre recette..."):     #Animation de chargement
            try:
                # Appel à Pydantic AI
                result = agent.run_sync(f"Donne-moi une recette détaillée pour : {plat}")    #Envoie la demande au modèle IA.
                recette = result.output      #On récupère la sortie structurée au format Recette
                
                # Affichage de la recette
                st.success(" Recette générée avec succès !")
                
                # Nom du plat
                st.header(f" {recette.nom}")
                
                # Ingrédients
                st.subheader(" Ingrédients")
                for ing in recette.ingredients:
                    st.write(f"• {ing}")
                
                st.divider()
                
                # Étapes
                st.subheader(" Étapes de préparation")
                for i, etape in enumerate(recette.etapes, 1):#ajouter un numéro automatique devant chaque étape
                    st.write(f"**{i}.** {etape}")
                
            except Exception as e:
                st.error(f" Erreur : {e}")
    else:
        st.warning("Veuillez entrer un nom de plat")

# Footer
st.divider()
st.caption("Projet Pydantic AI - Générateur de recettes structurées")
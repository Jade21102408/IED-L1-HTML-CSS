# *******************************************************
# Nom......... : bot.py
# Rôle ....... : Chatbot interactif dans le terminal.
# Auteur ..... : Jade Colombo
# Version .... : V2.0 du 07/12/2026
# Licence .... : Réalisé dans le cadre du cours HTML & CSS
#
# Compilation : Aucune
# Usage       : Pour exécuter : python bot.py
# *******************************************************



#Définition de la fonction du chatbot
def mon_chatbot():
    print("Ravi de te rencontrer, je serai aujourd'hui ton interlocuteur privilégié")
    print("Si j'ai répondu à toutes tes questions, tu peux taper Ciao pour quitter")
    #Tant que l'utilisateur ne dit pas "ciao" la boucle continue
    while True:
        #On récupère la saisie de l'utilisateur et on la met en minuscule pour que la comparaison soit simplifiée
        message=input("Vous: ").lower()
        #Le chatbot répond au bonjour
        if "bonjour" in message:
            print("Chatbot: Bonjour !")
        #Le chatbot répond au bonsoir
        elif "bonsoir" in message:
            print("Chatbot: Bonsoir")
        #Le chatbot donne son âge
        elif "quel age" in message or "quel âge" in message or "ton age" in message or "ton âge" in message:
            print("Chatbot: Je suis né en 2023, j'ai donc 3 ans, mais ce n'est pas comme l'âge humain !")
        #Le chatbot répond à la demande de la météo
        elif "quel temps" in message or "météo" in message or "meteo" in message:
            print("Chatbot: Malheureusement je ne peux pas consulter la météo en direct, mais j'espère qu'il fera beau aujourd'hui.")
        #Le chatbot répond à la question de comment il va
        elif "ca va" in message or "ça va" in message:
            print("Chatbot: Je vais super bien merci, j'espère que toi aussi")
        #Le chatbot donne son prénom
        elif "prenom" in message or "prénom" in message or "nom" in message or "t'appelles" in message:
            print("Chatbot: Je m'appelle Loly")
        #Le chatbot dit qu'il est un robot
        elif "es-tu un robot" in message or "es tu un robot" in message or "tu es un robot" in message or "bot" in message or "robot" in message :
            print("Chatbot: Oui je suis bien un robot !")
        #le chatbot explique à quoi sert un licol
        elif "licol" in message:
            print("Chatbot: Le licol sert surtout à attraper, manipuler et diriger le cheval à pied avec une longe.")
        #le chatbot explique à quoi sert un filet dans l'équitation
        elif "filet" in message:
            print("Chatbot: Le filet maintient le mors dans la bouche du cheval pour le diriger lorsqu'on le monte.")
        #le chatbot parle des qualités requises pour faire de l'équitation
        elif "équitation" in message or "equitation" in message or "cheval" in message or "chevaux" in message:
            print("Chatbot: L'équitation demande de la patience et de la douceur, que ce soit à pied ou à cheval !")
        #le chatbot explique le concept de galops
        elif "galop" in message or "galops" in message:
            print("Chatbot: Les galops sont les niveaux fédéraux en équitation, du Galop 1 pour débuter jusqu'au Galop 7 et plus.")
        #le chatbot indique les questions auxquelles il peut répondre
        elif "aide" in message or "quoi" in message or "questions" in message or "faire" in message:
            print("Chatbot: Tu peux me demander mon prénom, mon âge, si je vais bien, la météo, ou me poser des questions sur le licol, le filet, les galops et l'équitation !")
        #Si l'utilisateur dit "ciao" la boucle s'arrête
        elif "ciao" in message:
            print("Chatbot: Je suis content d'avoir pu parler avec toi! Au revoir.")
            break
        #Si les questions ne sont pas dans le programme, le robot dit qu'il n'a pas compris
        else:print("Chatbot : Désolé, je n'ai pas compris votre question. Pouvez-vous reformuler ?\n")

#Commande pour lancer la fonction
mon_chatbot()
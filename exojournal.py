diary = str(input("saisissez le nom de votre journal= "))

fichier = open(f"{diary}.txt", "a")


while True:
    choix = str(input("entrer q pour quitter: "))
    if choix != "q":
        fichier.write(choix+"\n")
    else :
        fichier.close()
        break

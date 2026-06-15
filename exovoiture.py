class voiture:
    def __init__(self, marque, modele, annee,vitesse):
        self.marque = marque
        self.modele = modele
        self.annee = annee
        self.vitesse = int(vitesse)

    
    def accelerer(self,valeur):
        valeur = int(valeur)
        self.vitesse += valeur
        print (f"Tu roules à {self.vitesse} km/h")

    
    def freiner(self,valeur00):
        valeur00 = int(valeur00)
        self.vitesse -= valeur00
        if self.vitesse > 0:
            self.vitesse = 0
            print("tu t'es bien controlé")
        else:
            print (f"Tu roules à {self.vitesse} km/h")


    def afficher_infos():
        print(f"nom: {self.name}")
        print(f"age: {self.age}")
        print(f"note: {self.grade}")
        print(f"moyenne: {self.med}")

class Etudiant:
    def __init__ (self, nom, age , notes, moyenne):
        self.name = nom
        self.age = age
        self.grade = notes
        self.med = moyenne
    
    def ajouter_note(self, note):
        self.grade.append(note)
        print(self.grade)
    
    def calculer_moyenne(self):
        moyenne = 0
        compte = 0
        for element in self.grade:
            moyenne = element + moyenne
            compte += 1
        moyenne = moyenne/compte
        self.med = moyenne
        return moyenne

        
    
    def afficher_informations(self):
        print(f"nom: {self.name}")
        print(f"age: {self.age}")
        print(f"note: {self.grade}")
        print(f"moyenne: {self.med}")



etudiant1 = Etudiant("Jojo", 17, [12,15, 18], 0) 
etudiant2 = Etudiant("Rose",10, [13,8,15 ], 0)

note = int (input("Saisissez une nouvelle note: "))
etudiant1.ajouter_note(note)
etudiant2.ajouter_note(note)
etudiant1.calculer_moyenne()
etudiant2.calculer_moyenne()
etudiant1.afficher_informations()
etudiant2.afficher_informations()

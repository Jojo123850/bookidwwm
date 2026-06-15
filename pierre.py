import tkinter as tk
import random

Victoire = 0
Defaite = 0
egalite= 0
a= 0
b= 0

fenetre = tk.Tk()

def commence():
    global Victoire, Defaite, a, b, egalite

    if a== "Pierre" and b=="Pierre":
        print("égalité")
        egalite+= 1
        label.config(text = f"Victoire: {Victoire}  Defaite: {Defaite} Egalité: {egalite}")
    elif a=="Pierre" and b=="Papier":
        


    


def pierre():
    pass

def papier():
    pass

def ciseau():
    pass



bouton1 = tk.Button(fenetre, text="Pierre")
bouton1.pack()

bouton2 = tk.Button(fenetre, text="Papier")
bouton2.pack()

bouton3 = tk.Button(fenetre, text="Ciseaux")
bouton3.pack()

    
label = tk.Label(fenetre, text = f"Victoire: {Victoire}  Defaite: {Defaite} Egalité: {egalite}")
label.pack()

    
label = tk.Label(fenetre, text = f"")
label.pack()

    
label = tk.Label(fenetre, text = f"")
label.pack()


fenetre.geometry("1024x768")
fenetre.mainloop()
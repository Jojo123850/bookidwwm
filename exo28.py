import tkinter as tk


fenetre = tk.Tk()
fenetre.title("ma 1ère fenêtre tkinter!!☺")
compteur = 0

def interfacegraph():
    global compteur
    compteur = compteur + 1
    label.config(text = f"{compteur}")

def interfacegraph2():
    global compteur
    compteur = 0
    label.config(text = f"{compteur}")

    
label = tk.Label(fenetre, text = f"{compteur}")
label.pack()


bouton1 = tk.Button(fenetre, text="Incrémenter", command=interfacegraph)
bouton1.pack()

bouton2= tk.Button(fenetre, text="Réinitialiser", command=interfacegraph2)
bouton2.pack()

fenetre.geometry("1024x768")
fenetre.mainloop()
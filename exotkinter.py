import tkinter as tk


fenetre = tk.Tk()
fenetre.title("ma 1ère fenêtre tkinter!!☺")

def interface():
# modifie le label
    label.config(text= "Non,Tu es con")
def interface2():
    label.config(text= "Non non plus, t'es pire")
    

# ici ça commenceeeeee
# texte
label = tk.Label(fenetre, text = "Est-ce que je suis bête?")
label.pack()

# bouton
bouton1 = tk.Button(fenetre, text="Réponse 1", command=interface)
bouton1.pack()

bouton2= tk.Button(fenetre, text="Réponse 2", command= interface2)
bouton2.pack()



fenetre.geometry("1024x768")
fenetre.mainloop()
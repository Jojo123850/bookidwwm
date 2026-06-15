import tkinter as tk


fenetre = tk.Tk()
fenetre.title("ma 2ème fenêtre tkinter!!☺")

def interA():
    nom = champ_saisie.get()
    label.config(text= f"Bonjour {nom}")

def interB():
    nom = champ_saisie.get()
    label.config(text= f"Salama {nom}")

label = tk.Label(fenetre, text = "Bonjour")
label.pack()

button1 = tk.Button(fenetre, text="Voir en français",  command= interA)
button1.pack()

button2= tk.Button(fenetre, text="Voir en malgache", command= interB)
button2.pack()

champ_saisie = tk.Entry(fenetre)
champ_saisie.pack()

fenetre.geometry("1024x768")
fenetre.mainloop()
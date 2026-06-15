import tkinter as tk
from datetime import datetime, time, date
fenetre = tk.Tk()

datetime(year= 2026, month=1, day=30, hour=15, minute=11, second=45)
print(datetime.now())
fichier = open("fichiertexte.txt", "w")

def journalintime():
    valeur = champ_saisie.get()
    listbox.insert(tk.END, f"{datetime.now()} : {valeur}")
    fichier = open("fichiertexte.txt", "a")
    fichier.write(f"{datetime.now()}: {valeur}\n")
    

champ_saisie = tk.Entry(fenetre)
champ_saisie.grid(row=0, column=0)

bouton1 = tk.Button(fenetre, text="Sauvegarde", command= journalintime)
bouton1.grid(row=1, column=0)

listbox = tk.Listbox(fenetre, width=180)
listbox.grid(row=2, column=0)

fenetre.geometry("1024x768")
fenetre.mainloop()

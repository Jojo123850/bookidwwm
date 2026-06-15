import tkinter as tk

fenetre = tk.Tk()

listbox = tk.Listbox(fenetre)
listbox.pack()

def change():
    try:
        choix = listbox.curselection()
        color= listbox.get(choix[0])

        if color == "Red":
           fenetre.config(bg= "red")
        elif color == "Green":
            fenetre.config(bg= "green")
        elif color == "Blue":
            fenetre.config(bg="blue")
        elif color == "yellow":
            fenetre.config(bg="yellow")
        elif color == "purple":
            fenetre.config(bg="purple")
        elif color == "black":
            fenetre.config(bg="black")
    except :
        print("La couleur existe pas ! ")
    

listbox.insert(tk.END, "Red")
listbox.insert(tk.END, "Green")
listbox.insert(tk.END, "Blue")
listbox.insert(tk.END, "yellow")
listbox.insert(tk.END, "black")
listbox.insert(tk.END, "purple")


bouton1 = tk.Button(fenetre, text="Voir la couleur de l'arrière plan", command= change)
bouton1.pack()


fenetre.geometry("1024x768")
fenetre.mainloop()
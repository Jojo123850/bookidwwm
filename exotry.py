def additionner(a, b):
    return a + b

def soustraire(a, b):
    return a - b

def multiplier(a, b):
    return a * b

def diviser(a, b):
    try:
        return a / b
    except ZeroDivisionError:
        return "Erreur, division par zéro !"
    
try:    
    a = int(input("Entrez le premier nombre "))
    b = int(input("Entrez le deuxième nombre "))
    operation = input("Entrez l'opération à effectuer (+, -, /, *) : ")

    if operation == "+":
        print(additionner(a, b))
    elif operation == "-":
        print(soustraire(a, b))
    elif operation == "/":
        print(diviser(a, b))
    elif operation == "*":
        print(multiplier(a, b))
    else:
        print("Opération inconnue !")

except ValueError:
    print("non c'est pas ça")
except Exception as e:
    print("Erreur inattendue", str(e))
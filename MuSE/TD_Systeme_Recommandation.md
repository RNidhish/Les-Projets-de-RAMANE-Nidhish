# TD Systeme de recommandation

## 1 - Preliminaires : Vecteurs d'attributs

-   Produit R

    -   Hobbit
    -   Magicien
    -   Voyage
    -   Aventure
    -   Fantastique
    -   Tresor
    -   Montagne
    -   Dragon

-   Produit J

    -   Dragon
    -   Aventure
    -   Guerrier
    -   Magicien
    -   Jeu
    -   Imagination
    -   Fantastique
    -   Monde

-   **R union J**

    -   Hobbit
    -   Magicien
    -   Voyage
    -   Aventure
    -   Fantastique
    -   Tresor
    -   Montagne
    -   Dragon
    -   Guerrier
    -   Jeu
    -   Imagination
    -   Monde

-   ### Vectors
    -   Vr -> [1,1,1,1,1,1,1,1,0,0,0,0]
    -   Vj -> [0,1,0,1,1,0,0,1,1,1,1,1]

## Mesures de similarite

1. SIMcos(Vr, Vj) = (Vr . Vj) / (|Vr| X |Vj|) = 4 / (root(8) X root(8)) = 4/8 = 1/2 = 0.5

    Sachant que 0 -> Faible similarite & 1 -> Forte similarite, on en deduit que les 2 textes son quelque peu similaire

---

2. SIMde(Vr, Vj) = root(8) = ~2.82

---

3. SIMj(Vr, Vj) = 4/12 = 0,3333...

## Systemes de recommandation basiques

### User based

V1 = [1,1,1,1,0,0,0] => |V1| = root(4)
V2 = [2,0,1,0,1,0,0] => |V2| = root(6)
V3 = [3,1,0,0,0,1,1] => |V3| = root(12)
V4 = [2,1,0,1,1,0,0] => |V4| = root(7)

SIMcos(V4, V1) = 0.70
SIMcos(V4, V2) = 0.71
SIMcos(V4, V3) = 0.73

Pred (U4, M1) = (4 x 0,7 + 5 x 0.71 + 2 x 0.73) / (0.7 + 0.71 + 0.73) = ~ 3.649
Pred (U4, M2) = (3 x 0,7 + 4 x 0.71 + 5 x 0.73) / (0.7 + 0.71 + 0.73) = ~ 4,014
Pred (U4, M3) = (2 x 0,7 + 3 x 0.71 + 4 x 0.73) / (0.7 + 0.71 + 0.73) = ~ 3,014
Pred (U4, M4) = (4 x 0,7 + 3 x 0.71 + 5 x 0.73) / (0.7 + 0.71 + 0.73) = ~ 4,009

### Object based

M1 = [1,0,0,0,0,1]
M2 = [0,0,1,0,0,2]
M3 = [0,0,0,1,0,0]
M4 = [0,0,0,0,1,3]
M5 = [1,0,0,0,0,0]

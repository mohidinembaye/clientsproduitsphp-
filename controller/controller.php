<?php

function menuProducts(): void {
        global $products, $productsArchived,$clients,$commandes;
   // saveProduct();
   // archiverProduit ();
   // listerProduits($products);
       listerClientsSansCommande($clients, $commandes);
   // saveClient();
}
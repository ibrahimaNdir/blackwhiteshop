echo "<tr>";
                            echo "<td>" . ($index + 1) . "</td>";
                            echo "<td>" . $article['designation'] . "</td>";
                            echo "<td>" . $article['prixunitaire'] . "</td>";
                            // Ajoutez d'autres colonnes au besoin
                            echo "</tr>";



                            
                            $total += $article['prixunitaire'];
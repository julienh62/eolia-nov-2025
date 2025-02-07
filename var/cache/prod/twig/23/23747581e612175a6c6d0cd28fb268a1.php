<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* admin/admin_agenda/listtoprint.html.twig */
class __TwigTemplate_abc20ddb11c239684203a679f845bc6c extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 75
        yield " 
";
        // line 76
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        yield from [];
    }

    // line 1
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 2
        yield "

";
        // line 4
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["groupedItems"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            yield " 
    <h1 class=\"unefois\" data-id=\"item-title\"> Activité:  ";
            // line 5
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, false, 5), "html", null, true);
            yield "</h2>
    <h1 class=\"deuxfois\" data-id-start=\"item\"> Date ";
            // line 6
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "start", [], "any", false, false, false, 6), "html", null, true);
            yield "   </h2>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 8
        yield "

           
 <div class=\"calendaraccueil\">
        ";
        // line 12
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "staffs", [], "any", false, false, false, 12));
        foreach ($context['_seq'] as $context["_key"] => $context["staff"]) {
            // line 13
            yield "            <h2> Staff: ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["staff"], "fullName", [], "any", false, false, false, 13), "html", null, true);
            yield " </h2>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['staff'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 15
        yield "  </div>

  
<div class=\"printt\">
   
       
            <table class = \"tableaulien\">
                <thead>
                  <tr>
                       <th style=\"font-size: 22px; text-align: center;padding-left:3rem; border: 1px solid black;padding:8px;text-align: center;\">Nom </th>

                      <th style=\"font-size: 22px; text-align: center;padding:3rem; border: 1px solid black;padding:8px;text-align: center;\">Quantité  </th>

                      <th style=\"font-size: 22px; text-align: center;padding:3rem; border: 1px solid black;padding:8px;text-align: center;\">Présent </th>

                      <th style=\"font-size: 22px; text-align: center;padding:3rem; border: 1px solid black;padding:8px;text-align: center;\">Prix unitaire </th>
              
                      <th style=\"font-size: 22px; text-align: center;padding:3rem; border: 1px solid black;padding:8px;text-align: center;\">Total </th>

                       <th style=\"font-size: 22px; text-align: center;padding:3rem; border: 1px solid black;padding:8px;text-align: center;\">Solde/encours </th>

                      <th style=\"font-size: 22px; text-align: center;padding:3rem; border: 1px solid black;padding:8px;text-align: center;\">Encaissement </th>

                  </tr>
                </t
               ";
        // line 42
        yield "
          
                ";
        // line 44
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["groupedItems"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            yield " 
                          <tr>
                            <td style=\"font-size: 22px; text-align:center;padding:1rem 2rem 1rem 2rem;font-weight: 600;\">";
            // line 46
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "fullName", [], "any", false, false, false, 46), "html", null, true);
            yield "</td>
                            <td style=\"font-size: 22px; text-align:center;padding:1rem 2rem 1rem 2rem;\">";
            // line 47
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 47), "html", null, true);
            yield "</td>
                              <td style=\"font-size: 22px; text-align:center;padding:1rem 2rem 1rem 2rem;\"> .....  </td>
                            <td style=\"font-size: 22px; text-align:center;padding:1rem 2rem 1rem 2rem;\">";
            // line 49
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityPrice", [], "any", false, false, false, 49) / 100), "html", null, true);
            yield " €</td>
                         
                            <td style=\"font-size: 22px; text-align:center;padding:1rem 2rem 1rem 2rem;\">";
            // line 51
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 51) * CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityPrice", [], "any", false, false, false, 51)) / 100), "html", null, true);
            yield " €</td>

                              <td style=\"font-size: 22px; text-align:center;padding:1rem 2rem 1rem 2rem; font-weight: 600;\">";
            // line 53
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "remainingPaymentsByUser", [], "any", false, false, false, 53)), "html", null, true);
            yield "</td> 
                            <td style=\"font-size: 22px; text-align:center;padding:1rem 2rem 1rem 2rem; font-weight: 600;\">......</td>  
                          ";
            // line 56
            yield "
                  

                           
                          </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 62
        yield "        
          </table>
      

       
</div>


      <div class =\"show-detail\">

               <button id=\"printButton\" style=\"font-size: 22px; margin:3rem;\">Imprimer</button>
       </div>

";
        yield from [];
    }

    // line 76
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 77
        yield " 
  <script>
        document.getElementById('printButton').addEventListener('click', function() {
            // Utilisez la fonction d'impression du navigateur
            window.print();
        });

        // Cacher le bouton lors de l'impression
        window.onbeforeprint = function() {
            document.getElementById('printButton').style.display = 'none';
        };

        // Restaurer le bouton après l'impression
        window.onafterprint = function() {
            document.getElementById('printButton').style.display = 'block';
        };


    // Créer un Set pour stocker les titres uniques
    const titles = new Set();
    
 // Sélectionner tous les éléments avec la classe 'unefois'
    const elements = document.querySelectorAll('.unefois');
    console.log('Elements trouvés :', elements);

    // Sélectionner tous les éléments avec la classe 'deuxfois'
    const elementsDeuxfois = document.querySelectorAll('.deuxfois');
    console.log('Elements deuxfois trouvés :', elementsDeuxfois);


   // Fonction pour masquer les éléments en double
function hideDuplicates(elements) {
    elements.forEach(element => {
        const title = element.getAttribute('data-id');
        console.log('title', title);

        // Vérifier si le titre est déjà dans le Set
        if (titles.has(title)) {
            console.log('Doublon trouvé, masquage de l\\'élément :', element);
            element.style.display = 'none'; // Masquer l'élément
        } else {
            // Ajouter le titre au Set
            console.log('Titre ajouté au Set :', title);
            titles.add(title);
        }
    });
}

// Masquer les éléments en double pour la classe 'unefois'
hideDuplicates(elements);

// Masquer les éléments en double pour la classe 'deuxfois'
hideDuplicates(elementsDeuxfois);






    </script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/admin_agenda/listtoprint.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  200 => 77,  193 => 76,  175 => 62,  164 => 56,  159 => 53,  154 => 51,  149 => 49,  144 => 47,  140 => 46,  133 => 44,  129 => 42,  102 => 15,  93 => 13,  89 => 12,  83 => 8,  75 => 6,  71 => 5,  65 => 4,  61 => 2,  54 => 1,  49 => 76,  46 => 75,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/admin_agenda/listtoprint.html.twig", "/var/www/symfony/templates/admin/admin_agenda/listtoprint.html.twig");
    }
}

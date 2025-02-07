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

/* _partials/_navaccueil.html.twig */
class __TwigTemplate_9585812c4d7c50040e12af0dec782dda extends Template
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
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!-- page accueil -->

<header id=\"navbar\" class=\"nav\">
    <a class=\"navbar-brand\" href=\"/\">
\t\t\t<img src=\"";
        // line 5
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("assets/uploads/votre-logo.png"), "html", null, true);
        yield "\" alt=\"logo\"></a>
     

     <div class=\"dropdown-1\">
        <button>Consulter le planning</button> 
            <div class=\"content\">
             <a href=\"";
        // line 11
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_agenda");
        yield "\"> Toutes les activités</a> 
                 ";
        // line 12
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable($this->extensions['App\Twig\GenerateLinkExtension']->generateCategoryLinks());
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 13
            yield "                 ";
            // line 14
            yield "                <a class=\"asous\" href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_agenda_by_category", ["categoryTitle" => CoreExtension::getAttribute($this->env, $this->source, $context["category"], "titleCategory", [], "any", false, false, false, 14)]), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "titleCategory", [], "any", false, false, false, 14), "html", null, true);
            yield "</a>
              ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['category'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 16
        yield "            </div>
              ";
        // line 18
        yield "
    </div>

         <a class=\"aderoulant\" href=\"";
        // line 21
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home");
        yield "\">Formulaire de recherche</a>

 \t\t\t
        <a class=\"aderoulant\" href=\"";
        // line 24
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_contact_form");
        yield "\">Contact</a>
\t\t
    




\t\t";
        // line 31
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 31)) {
            // line 32
            yield "
\t\t\t
\t\t\t\t<a href=\"";
            // line 34
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_purchase");
            yield "\">Commandes</a>
\t\t\t
\t\t\t\t<a class=\"aderoulant\" href=\"";
            // line 36
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
            yield "\">Déconnexion</a>
\t\t\t
\t\t\t\t";
            // line 39
            yield "\t\t\t\t<a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_index");
            yield "\"id=\"panier-link\">🛒
\t\t\t  \t(";
            // line 40
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, ($context["cartService"] ?? null), "total", [], "any", false, false, false, 40)), "html", null, true);
            yield ")
\t\t\t\t</a>
\t\t\t
\t\t\t";
        } else {
            // line 44
            yield "\t\t\t
\t\t\t\t<a href=\" ";
            // line 45
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_registration");
            yield "\">Création compte</a>
\t\t\t
\t\t\t\t<a href=\"";
            // line 47
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\">Connexion</a>
\t\t\t
\t\t\t";
        }
        // line 50
        yield "
       <a href=\"";
        // line 51
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_agenda");
        yield "\">Admin</a>




  </div>
   
</nav>


     <a class=\"icon\" onclick = \"myFunction()\">&#9776;</a>

</header>


<div id=\"slider\">
                <img class=\"imgslider\" alt=\"char à voile\" id=\"slide\">

           
                <div id=\"precedent\" onclick=\"ChangeSlide(-1)\">&lt;</div>
                <div id=\"suivant\" onclick=\"ChangeSlide(1)\">&gt;</div>
</div>
<!--<div id=\"slidermobil\">
           ";
        // line 75
        yield "              </a> 

                <div id=\"precedentmob\" onclick=\"ChangeSlideMob(-1)\">&lt;</div>
                <div id=\"suivantmob\" onclick=\"ChangeSlideMob(1)\">&gt;</div>
</div> -->
 <button class=\"consultplaning\" type=\"button\">
   <a class=\"aderoulant\" href=\"";
        // line 81
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_presentation");
        yield "\">Réserver et Consulter le planing</a>
  </button>
<script>
   console.log(\"cc-menu.js\");
/*le bouton icon va permuter nav et navresponsive au click */
function myFunction() {
 var x = document.getElementById(\"navbar\");
 if (x.className === \"nav\") {
     x.className += \" responsive\";

 } else {
     x.className = \"nav\";
 }
}
// Récupérer l'élément du lien du panier
let panierLink = document.getElementById(\"panier-link\");

// Récupérer le montant du panier
let montantPanier = parseFloat(panierLink.innerText.match(/([0-9.]+)/)[0]);

// Vérifier si le montant est différent de 0.00 €
if (montantPanier !== 0.0) {
  // Créer un nouvel élément de texte
  var texteFinaliserCommande = document.createTextNode(
    \"Finalisez votre commande\"
  );

  // Ajouter le texte à l'élément du lien du panier
  panierLink.appendChild(texteFinaliserCommande);

  // Appliquer le style rouge au texte ajouté
  panierLink.style.color = \"red\";
}
</script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "_partials/_navaccueil.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  181 => 81,  173 => 75,  147 => 51,  144 => 50,  138 => 47,  133 => 45,  130 => 44,  123 => 40,  118 => 39,  113 => 36,  108 => 34,  104 => 32,  102 => 31,  92 => 24,  86 => 21,  81 => 18,  78 => 16,  67 => 14,  65 => 13,  61 => 12,  57 => 11,  48 => 5,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "_partials/_navaccueil.html.twig", "/var/www/symfony/templates/_partials/_navaccueil.html.twig");
    }
}

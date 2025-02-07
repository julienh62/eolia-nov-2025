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

/* _partials/_nav_admin.html.twig */
class __TwigTemplate_0f2dcbdd10e977d9890b77f899de2b20 extends Template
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
        yield "

<header id=\"navbar\" class=\"nav\">
    <a class=\"navbar-brand\" href=\"/\">
\t\t\t<img src=\"";
        // line 5
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("assets/uploads/Votre-logo.png"), "html", null, true);
        yield "\" alt=\"logo\"></a>
      
\t\t\t\t\t\t\t <a class=\"dropdown-item\" href=\"";
        // line 7
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_agenda");
        yield " \">Agenda</a>
\t\t\t\t\t\t
\t\t\t\t\t\t\t<a class=\"dropdown-item\" href=\"";
        // line 9
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_staff_index");
        yield " \">Staffs</a>

\t\t\t\t\t\t\t<a class=\"dropdown-item\" href=\"";
        // line 11
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_index");
        yield " \">Catégories </a>
\t\t\t\t\t
\t\t\t\t\t\t\t<a class=\"dropdown-item\" href=";
        // line 13
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_user_index");
        yield " > Liste des utilisateurs</a>\t
\t\t\t\t\t\t\t
\t\t\t\t\t\t\t<a class=\"dropdown-item\" href=\"";
        // line 15
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_user_new");
        yield "\"> Créer un utilisateur</a>
\t\t\t\t\t\t\t
                            <a class=\"dropdown-item\" href=\"";
        // line 17
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_payment");
        yield "\"> Paiements</a>

                             <a class=\"dropdown-item\" href=\"";
        // line 19
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_typeofpayment_index");
        yield "\">Type de paiement</a>

\t\t\t\t\t\t\t<a class=\"dropdown-item\" href=\"";
        // line 21
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_setting_index");
        yield " \"> Réglages</a>
  </div>
   
</nav>


     <a class=\"icon\" onclick = \"myFunction()\">&#9776;</a>

</header>
 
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
</script>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "_partials/_nav_admin.html.twig";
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
        return array (  88 => 21,  83 => 19,  78 => 17,  73 => 15,  68 => 13,  63 => 11,  58 => 9,  53 => 7,  48 => 5,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "_partials/_nav_admin.html.twig", "/var/www/symfony/templates/_partials/_nav_admin.html.twig");
    }
}

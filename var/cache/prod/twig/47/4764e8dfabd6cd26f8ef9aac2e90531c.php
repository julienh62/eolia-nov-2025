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

/* activity/show.html.twig */
class __TwigTemplate_8cf0746533ad515b4c8ed0d317964940 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.html.twig", "activity/show.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Calendar-show";
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "   <div class=\"milieu\">
    <h1> ";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "title", [], "any", false, false, false, 7), "html", null, true);
        yield "</h1>
     
       
        <img class=\"imgsite\" src=\"";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/images/" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "category", [], "any", false, false, false, 10), "image", [], "any", false, false, false, 10))), "html", null, true);
        yield "\" alt=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "title", [], "any", false, false, false, 10), "html", null, true);
        yield " Baie de Somme\">




       <table class=\"table\">
        <tbody>
            
            <tr>
                <th>Titres</th>
                <td>";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "title", [], "any", false, false, false, 20), "html", null, true);
        yield "</td>
                
            </tr>

        

            <tr>
                <th>Début de la séance</th>
                <td>";
        // line 28
        yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "start", [], "any", false, false, false, 28)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "start", [], "any", false, false, false, 28), "Y-m-d H:i:s"), "html", null, true)) : (""));
        yield "</td>
            </tr>
            <tr>
                <th>Fin de la séance</th>
                <td>";
        // line 32
        yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "start", [], "any", false, false, false, 32)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "start", [], "any", false, false, false, 32), "Y-m-d H:i:s"), "html", null, true)) : (""));
        yield "</td>
            </tr>
           
     <tr>
       <th>Prix</th>
         <td>";
        // line 37
        yield (( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "modifiedPrice", [], "any", false, false, false, 37))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "modifiedPrice", [], "any", false, false, false, 37)), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "category", [], "any", false, false, false, 37), "categorySetting", [], "any", false, false, false, 37), "price", [], "any", false, false, false, 37)), "html", null, true)));
        yield "</td>
      </tr>
       

            <tr>
                <th>Quantité-disponible</th>
                <td>";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "stock", [], "any", false, false, false, 43), "html", null, true);
        yield "</td>
            </tr>

               
           <!--  <tr>
                <th>quantité commandée</th>
                <td>";
        // line 49
        yield "</td>
                
            </tr> -->
      
      
  </tbody>
    </table>
     </div>   
    

";
        // line 59
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "stock", [], "any", false, false, false, 59) > 0)) {
            // line 60
            yield "     <div class=\"milieu\">
           <a href=\"";
            // line 61
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cart_add", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["activity"] ?? null), "id", [], "any", false, false, false, 61)]), "html", null, true);
            yield "\">Ajouter au panier</a>
          <a href=\"";
            // line 62
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
            yield "\">Retour à la liste</a>
    </div>
";
        } else {
            // line 65
            yield "    <div class=\"milieu\">
                 <p>Stock insuffisant</p>
                
           </div>
";
        }
        // line 70
        yield "  
  
    
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "activity/show.html.twig";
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
        return array (  172 => 70,  165 => 65,  159 => 62,  155 => 61,  152 => 60,  150 => 59,  138 => 49,  129 => 43,  120 => 37,  112 => 32,  105 => 28,  94 => 20,  79 => 10,  73 => 7,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "activity/show.html.twig", "/var/www/symfony/templates/activity/show.html.twig");
    }
}

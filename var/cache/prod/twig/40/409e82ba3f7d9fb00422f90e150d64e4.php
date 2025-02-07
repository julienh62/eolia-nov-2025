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

/* admin/admin_calendar/show_userlist.html.twig */
class __TwigTemplate_72542567a244adc2279a0cfeb0af88a0 extends Template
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
        yield "


";
        // line 4
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 68
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        yield from [];
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 5
        yield "

 
    <h1>  ";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "title", [], "any", false, false, false, 8), "html", null, true);
        yield " </h1>
   <h2>Date: ";
        // line 9
        yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "start", [], "any", false, false, false, 9)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "start", [], "any", false, false, false, 9), "Y-m-d H:i:s"), "html", null, true)) : (""));
        yield "</h2>
  <h2> ";
        // line 10
        yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "end", [], "any", false, false, false, 10)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "end", [], "any", false, false, false, 10), "Y-m-d H:i:s"), "html", null, true)) : (""));
        yield " </h2>




    <table class=\"table\">
        <tbody>


      

    
         ";
        // line 26
        yield "        

  <tr>
    <th style=\"font-size: 22px; text-align: center;\">Nom du client</th>
    <th style=\"font-size: 22px; text-align: center;\">Quantité commandée</th>
</tr>
";
        // line 32
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["clientTotals"] ?? null));
        foreach ($context['_seq'] as $context["clientName"] => $context["totals"]) {
            // line 33
            yield "    <tr>
        <td style=\"font-size: 22px; text-align: center;\">";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["clientName"], "html", null, true);
            yield "</td>
        <td style=\"font-size: 22px; text-align: center;\">";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["totals"], "totalQuantity", [], "any", false, false, false, 35), "html", null, true);
            yield "</td>
    </tr>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['clientName'], $context['totals'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 38
        yield "
<hr>

<tr>
    <th style=\"font-size: 22px; text-align: center;\">Total </th>
    <td style=\"font-size: 22px; text-align: center;\">";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["sommequantitecommande"] ?? null), "html", null, true);
        yield "</td>
</tr>
<tr>
    <th style=\"font-size: 22px; text-align: center;\">Quantité-restante</th>
    <td style=\"font-size: 22px; text-align: center;\">";
        // line 47
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["calendar"] ?? null), "stock", [], "any", false, false, false, 47), "html", null, true);
        yield "</td>
</tr>

 

<hr>
       
      
  

       

        </tbody>
    </table>
<div class =\"show-detail\">

  <button id=\"printButton\">Imprimer</button>
</div>


";
        yield from [];
    }

    // line 68
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 69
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
    </script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/admin_calendar/show_userlist.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  166 => 69,  159 => 68,  133 => 47,  126 => 43,  119 => 38,  110 => 35,  106 => 34,  103 => 33,  99 => 32,  91 => 26,  76 => 10,  72 => 9,  68 => 8,  63 => 5,  56 => 4,  51 => 68,  49 => 4,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/admin_calendar/show_userlist.html.twig", "/var/www/symfony/templates/admin/admin_calendar/show_userlist.html.twig");
    }
}

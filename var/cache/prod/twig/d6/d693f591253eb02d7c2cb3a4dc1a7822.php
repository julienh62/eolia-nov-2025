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

/* payment/index.html.twig */
class __TwigTemplate_82810848a4299e3ae21a03832552a6d1 extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "payment/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Allpayment ";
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
        yield " <h1>Tous les paiements ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "username", [], "any", false, false, false, 6), "html", null, true);
        yield "</h1>

  <table border=\"1\">
    <thead>
      <tr>
        <th>Activity Name</th>
        <th>Activity Start</th>
        <th>Activity End</th>
         <th>Activity Price</th>
         <th>Quantité</th>
        <th>Total</th>
    
        
  
       
       
      </tr>
    </thead>
    <tbody>
      ";
        // line 25
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["userPurchase"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["purchase"]) {
            // line 26
            yield "        <tr>
          <td>";
            // line 27
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "activityName", [], "any", false, false, false, 27), "html", null, true);
            yield "</td>
          <td>";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "activityStart", [], "any", false, false, false, 28), "Y-m-d H:i:s"), "html", null, true);
            yield "</td>
          <td>";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "activityEnd", [], "any", false, false, false, 29), "Y-m-d H:i:s"), "html", null, true);
            yield "</td>
             <td>";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "activityPrice", [], "any", false, false, false, 30)), "html", null, true);
            yield "</td>
              <td>";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "quantity", [], "any", false, false, false, 31), "html", null, true);
            yield "</td>
              <td>";
            // line 32
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "activityPrice", [], "any", false, false, false, 32) / 100) * CoreExtension::getAttribute($this->env, $this->source, $context["purchase"], "quantity", [], "any", false, false, false, 32)), "html", null, true);
            yield "</td>
            ";
            // line 34
            yield "  

         
       
        </tr>
      ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['purchase'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 40
        yield "    </tbody>
  </table>
  

    ";
        // line 44
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["paymentDetails"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["payment"]) {
            // line 45
            yield "        <h3> Paiement : ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "value", [], "any", false, false, false, 45)), "html", null, true);
            yield " Date : ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "created", [], "any", false, false, false, 45), "Y-m-d H:i:s"), "html", null, true);
            yield " Payé avec : ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "title", [], "any", false, false, false, 45), "html", null, true);
            yield "</h3>  
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['payment'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 47
        yield "
  <h2>Total des commandes  ";
        // line 48
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(($context["totalAllPurchase"] ?? null)), "html", null, true);
        yield "</h2>
  <h2>Total des paiements ";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(($context["sommeTotalPayment"] ?? null)), "html", null, true);
        yield "</h2>
  <h2>Reste à payer ";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(($context["restToPay"] ?? null)), "html", null, true);
        yield "</h2>


       
 


    <a href=\"";
        // line 57
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\">Retour à la liste</a>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "payment/index.html.twig";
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
        return array (  179 => 57,  169 => 50,  165 => 49,  161 => 48,  158 => 47,  145 => 45,  141 => 44,  135 => 40,  124 => 34,  120 => 32,  116 => 31,  112 => 30,  108 => 29,  104 => 28,  100 => 27,  97 => 26,  93 => 25,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "payment/index.html.twig", "/var/www/symfony/templates/payment/index.html.twig");
    }
}

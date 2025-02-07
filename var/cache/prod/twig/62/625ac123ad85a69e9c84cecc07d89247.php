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

/* admin/admin_payment/showAll.html.twig */
class __TwigTemplate_d230b1add573e73ec3422a4969e9bffd extends Template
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
        return "base.admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_payment/showAll.html.twig", 1);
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
        yield " <h1>All Payments for ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "username", [], "any", false, false, false, 6), "html", null, true);
        yield "</h1>

         <div class =\"purchasedesktop\">
   
          <table border=\"1\">
            <thead>
              <tr>
                      <th>Titre  </th>
                      <th>Quantité  </th>
                      <th>Début de la séance</th>
                      <th>Fin de la séance</th>
                      <th> Prix unitaire </th>
                      <th>Total </th>
                
                  </tr>
                </thead>
                               ";
        // line 23
        yield "                ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["groupedItems"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            yield " 
                          <tr>
                            <td>";
            // line 25
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityName", [], "any", false, false, false, 25), "html", null, true);
            yield "</td>
                            <td>";
            // line 26
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 26), "html", null, true);
            yield "</td>               
                         ";
            // line 28
            yield "                            <td>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityStart", [], "any", false, false, false, 28), "html", null, true);
            yield "</td>
                            <td>";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityEnd", [], "any", false, false, false, 29), "html", null, true);
            yield "</td>        
                            <td>";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityPrice", [], "any", false, false, false, 30)), "html", null, true);
            yield "
                             </td> 
                              <td>";
            // line 32
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 32) * CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityPrice", [], "any", false, false, false, 32)) / 100), "html", null, true);
            yield " €</td>
                              
                       
                          </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 37
        yield "        
          </table>
      </div>  
     <div>




</div>

    <div class =\"purchasemobil\">
      <h1>Mes paiements</h1>

              
                 ";
        // line 51
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["groupedItems"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            yield " 
              
                    <p class=\"item-mobile\">Activité</p>
                    <p class=\"datatitem\">";
            // line 54
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityName", [], "any", false, false, false, 54), "html", null, true);
            yield "</p>
              
                    <p class=\"item-mobile\">Date de début</p>
                    <p class=\"datatitem\">";
            // line 57
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityStart", [], "any", false, false, false, 57), "html", null, true);
            yield "</p>
              
                    <p class=\"item-mobile\">Date de fin</h3>
                    <p class=\"datatitem\">";
            // line 60
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityEnd", [], "any", false, false, false, 60), "html", null, true);
            yield "</p>
              
                    <p class=\"item-mobile\">Quantité</h3>
                    <p class=\"datatitem\">";
            // line 63
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 63), "html", null, true);
            yield "</p>

                    <p class=\"item-mobile\">Prix unitaire</h3>
                    <p class=\"datatitem\">";
            // line 66
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "activityPrice", [], "any", false, false, false, 66)), "html", null, true);
            yield "</p>
            
                    <p class=\"item-mobile\">Total</h3>
                    <p class=\"datatitem\">";
            // line 69
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "total", [], "any", false, false, false, 69)), "html", null, true);
            yield "</p>

                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 72
        yield "

            
      </div>  




    ";
        // line 80
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["paymentDetails"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["payment"]) {
            // line 81
            yield "        <h3> Paiement : ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "value", [], "any", false, false, false, 81)), "html", null, true);
            yield " Date : ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "created", [], "any", false, false, false, 81), "Y-m-d H:i:s"), "html", null, true);
            yield " Payé avec : ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "title", [], "any", false, false, false, 81), "html", null, true);
            yield "</h3>  
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['payment'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 83
        yield "
        <h2>Total des commandes  ";
        // line 84
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(($context["totalAllPurchase"] ?? null)), "html", null, true);
        yield "</h2>
        <h2>Total des paiements ";
        // line 85
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(($context["sommeTotalPayment"] ?? null)), "html", null, true);
        yield "</h2>
        <h2>Reste à payer ";
        // line 86
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(($context["restToPay"] ?? null)), "html", null, true);
        yield "</h2>




";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/admin_payment/showAll.html.twig";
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
        return array (  232 => 86,  228 => 85,  224 => 84,  221 => 83,  208 => 81,  204 => 80,  194 => 72,  185 => 69,  179 => 66,  173 => 63,  167 => 60,  161 => 57,  155 => 54,  147 => 51,  131 => 37,  120 => 32,  115 => 30,  111 => 29,  106 => 28,  102 => 26,  98 => 25,  90 => 23,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/admin_payment/showAll.html.twig", "/var/www/symfony/templates/admin/admin_payment/showAll.html.twig");
    }
}

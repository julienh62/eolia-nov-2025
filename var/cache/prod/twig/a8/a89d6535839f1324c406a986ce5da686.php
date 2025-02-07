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

/* admin/admin_payment/show.html.twig */
class __TwigTemplate_5159d0c74ea72c4502171f8ca8843ef6 extends Template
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
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_payment/show.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "payment ";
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
        yield "    <h1>paiement </h1>
<h1>Paiements de l'élément d'achat</h1>

<table>
    <tr>
    
        <th>Paiement Effectué</th>
        <th>Date du paiment</th>
    </tr>
    ";
        // line 15
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["paymentDetails"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["payment"]) {
            // line 16
            yield "        <tr>
       
            <td>";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "value", [], "any", false, false, false, 18), "html", null, true);
            yield "</td>
            <td>";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["payment"], "created", [], "any", false, false, false, 19), "Y-m-d H:i:s"), "html", null, true);
            yield "</td>
        </tr>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['payment'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 22
        yield "</table>

<table>
    <tr>
        <th>Activité</th>
        <th>Prix Unitaire</th>
          <th>Quantité</th>
        <th>  Somme totale des paiements:</th>
         <th> Solde à payer</th>
           <th> Statut</th>
    </tr>

        <tr>
           
            <td>";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "activityName", [], "any", false, false, false, 36), "html", null, true);
        yield "</td>
            <td>";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "activityPrice", [], "any", false, false, false, 37)), "html", null, true);
        yield "</td>
            <td>";
        // line 38
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "quantity", [], "any", false, false, false, 38), "html", null, true);
        yield "</td>
            <td>";
        // line 39
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["totalPayments"] ?? null), "html", null, true);
        yield " </td>
            <td>";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["remainingBalance"] ?? null), "html", null, true);
        yield "</td>
            <td>Statut: ";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["purchaseStatus"] ?? null), "html", null, true);
        yield "</td>
        </tr>
  
</table>



<a href=\"";
        // line 48
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_payment", ["purchaseItemId" => CoreExtension::getAttribute($this->env, $this->source, ($context["purchaseItem"] ?? null), "id", [], "any", false, false, false, 48)]), "html", null, true);
        yield "\">Ajouter un paiement</a>


<a href=\"";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_allPayments_show", ["userId" => ($context["userId"] ?? null)]), "html", null, true);
        yield "\">Voir tous les paiements</a>


    <a href=\"";
        // line 54
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_payment");
        yield "\">Retour à la liste</a>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/admin_payment/show.html.twig";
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
        return array (  160 => 54,  154 => 51,  148 => 48,  138 => 41,  134 => 40,  130 => 39,  126 => 38,  122 => 37,  118 => 36,  102 => 22,  93 => 19,  89 => 18,  85 => 16,  81 => 15,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/admin_payment/show.html.twig", "/var/www/symfony/templates/admin/admin_payment/show.html.twig");
    }
}

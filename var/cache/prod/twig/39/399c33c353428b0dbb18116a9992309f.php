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

/* purchase/payment.html.twig */
class __TwigTemplate_000c2874c280d1617e6d7e773034332f extends Template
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
            'javascripts' => [$this, 'block_javascripts'],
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
        $this->parent = $this->loadTemplate("base.html.twig", "purchase/payment.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "    Paiement stripe
";
        yield from [];
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 8
        yield "    <h1>Payez votre acompte avec Stripe</h1>
    <h3>Montant du paiement: ";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(($context["paymentAmount"] ?? null)), "html", null, true);
        yield "</h3>
    <div class=\"indicationpaiement\">
        <p>Numéro de carte bancaire test : 4242 4242 4242 4242</p>
        <p>Numéro à 3 chiffres et code postal</p>
    </div> 


<form id=\"payment-form\">
    <div id=\"card-element\"></div>

    <!-- Champ pour le numéro d'échéance 
    <div class=\"form-group\">
        <label for=\"installment-number\">Numéro d'échéance :</label>
        <input type=\"number\" id=\"installment-number\" name=\"installment-number\" min=\"1\" required>
    </div>-->

    <button id=\"submit\" class=\"btn btn-success\">
        <div class=\"spinner hidden\" id=\"spinner\"></div>
        <span id=\"button-text\">Payer avec Stripe</span>
    </button>
    <p id=\"card-error\" role=\"alert\"></p>
</form>




  
";
        yield from [];
    }

    // line 38
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 39
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
    <script src=\"https://js.stripe.com/v3/\"></script>

    <script>
        const clientSecret = '";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["clientSecret"] ?? null), "html", null, true);
        yield "';
        const stripePublicKey = '";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["stripePublicKey"] ?? null), "html", null, true);
        yield "';
        const redirectAfterSuccesUrl = \"";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getUrl("purchase_payment_success", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["purchase"] ?? null), "id", [], "any", false, false, false, 45)]), "html", null, true);
        yield "\";
    </script>
    <script src=\"/assets/js/payment.js\"></script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "purchase/payment.html.twig";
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
        return array (  132 => 45,  128 => 44,  124 => 43,  116 => 39,  109 => 38,  76 => 9,  73 => 8,  66 => 7,  60 => 4,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "purchase/payment.html.twig", "/var/www/symfony/templates/purchase/payment.html.twig");
    }
}

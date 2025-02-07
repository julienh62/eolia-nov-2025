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

/* purchase/paymentlien.html.twig */
class __TwigTemplate_4e53f291e8039973782d516c0c19968d extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "purchase/paymentlien.html.twig", 1);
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
 
   ";
        // line 10
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["allPurchaseDetails"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["purchase"]) {
            // line 11
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["purchase"]);
            foreach ($context['_seq'] as $context["_key"] => $context["detail"]) {
                // line 12
                yield "            <p>Début de l'activité : ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["detail"], "start", [], "any", false, false, false, 12), "Y-m-d H:i:s"), "html", null, true);
                yield "</p>
            <p>Fin de l'activité: ";
                // line 13
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["detail"], "end", [], "any", false, false, false, 13), "Y-m-d H:i:s"), "html", null, true);
                yield "</p>
            <p>Nom de l'activité :";
                // line 14
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["detail"], "activityName", [], "any", false, false, false, 14), "html", null, true);
                yield "</p>
            <p>Prix de l'activité: ";
                // line 15
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(CoreExtension::getAttribute($this->env, $this->source, $context["detail"], "activityPrice", [], "any", false, false, false, 15)), "html", null, true);
                yield "</p>
            <p>Quantité: ";
                // line 16
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["detail"], "quantity", [], "any", false, false, false, 16), "html", null, true);
                yield "</p>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['detail'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 18
            yield "        <br>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['purchase'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 20
        yield " 
     
    <div class=\"indicationpaiement\">
        <p>Numéro de carte bancaire test : 4242 4242 4242 4242</p>
        <p>Numéro à 3 chiffres et code postal</p>
    </div>
     <p> Total à régler :  ";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(($context["amountSomme"] ?? null)), "html", null, true);
        yield " </p>
     <p> Vous avez déja payé la somme de :  ";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(($context["paymentsTotal"] ?? null)), "html", null, true);
        yield " </p>
     <p> Vous allez payer la somme de :  ";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\AmountExtension']->amount(($context["paymentAmount"] ?? null)), "html", null, true);
        yield " </p>
    <form id=\"payment-form\">
        <div id=\"card-element\"></div>

        <!-- Champ pour le numéro d'échéance 
        <div class=\"form-group\">
            <label for=\"installment-number\">Numéro d'échéance :</label>
            <input type=\"number\" id=\"installment-number\" name=\"installment-number\" min=\"1\" required>
        </div>-->

        <button id=\"submit\" class=\"success\">
            <div class=\"spinner hidden\" id=\"spinner\"></div>
            <span id=\"button-text\">Payer avec Stripe</span>
        </button>
        <p id=\"card-error\" role=\"alert\"></p>
    </form>




  
";
        yield from [];
    }

    // line 51
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 52
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
    <script src=\"https://js.stripe.com/v3/\"></script>

    <script>
        const clientSecret = '";
        // line 56
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["clientSecret"] ?? null), "html", null, true);
        yield "';
        const stripePublicKey = '";
        // line 57
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["stripePublicKey"] ?? null), "html", null, true);
        yield "';
        const redirectAfterSuccesUrl = \"";
        // line 58
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getUrl("purchase_payment_success_lien", ["id" => ($context["purchaseId"] ?? null)]), "html", null, true);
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
        return "purchase/paymentlien.html.twig";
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
        return array (  184 => 58,  180 => 57,  176 => 56,  168 => 52,  161 => 51,  134 => 28,  130 => 27,  126 => 26,  118 => 20,  111 => 18,  103 => 16,  99 => 15,  95 => 14,  91 => 13,  86 => 12,  81 => 11,  77 => 10,  73 => 8,  66 => 7,  60 => 4,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "purchase/paymentlien.html.twig", "/var/www/symfony/templates/purchase/paymentlien.html.twig");
    }
}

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

/* invoice/new.html.twig */
class __TwigTemplate_7d511a7d84cf7b7b63ab4f17415aaf21 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "invoice/new.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "New Invoice - Invoice Management System";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "    <div class=\"row justify-content-center\">
        <div class=\"col-lg-10\">
            <div class=\"card\">
                <div class=\"card-header\">
                    <h2 class=\"mb-0\">Create New Invoice</h2>
                </div>
                <div class=\"card-body\">
                    ";
        // line 13
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 13, $this->source); })()), 'form_start', ["attr" => ["class" => "needs-validation", "novalidate" => "novalidate"]]);
        yield "
                    
                    <div class=\"row\">
                        <div class=\"col-md-4\">
                            ";
        // line 17
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 17, $this->source); })()), "invoiceDate", [], "any", false, false, false, 17), 'row', ["attr" => ["class" => "form-control"], "label_attr" => ["class" => "form-label"]]);
        // line 20
        yield "
                            ";
        // line 21
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 21, $this->source); })()), "invoiceDate", [], "any", false, false, false, 21), "vars", [], "any", false, false, false, 21), "errors", [], "any", false, false, false, 21)) > 0)) {
            // line 22
            yield "                                <div class=\"invalid-feedback d-block\">
                                    ";
            // line 23
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 23, $this->source); })()), "invoiceDate", [], "any", false, false, false, 23), "vars", [], "any", false, false, false, 23), "errors", [], "any", false, false, false, 23));
            foreach ($context['_seq'] as $context["_key"] => $context["error"]) {
                // line 24
                yield "                                        ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["error"], "message", [], "any", false, false, false, 24), "html", null, true);
                yield "
                                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['error'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 26
            yield "                                </div>
                            ";
        }
        // line 28
        yield "                        </div>
                        <div class=\"col-md-4\">
                            ";
        // line 30
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 30, $this->source); })()), "invoiceNumber", [], "any", false, false, false, 30), 'row', ["attr" => ["class" => "form-control"], "label_attr" => ["class" => "form-label"]]);
        // line 33
        yield "
                            ";
        // line 34
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 34, $this->source); })()), "invoiceNumber", [], "any", false, false, false, 34), "vars", [], "any", false, false, false, 34), "errors", [], "any", false, false, false, 34)) > 0)) {
            // line 35
            yield "                                <div class=\"invalid-feedback d-block\">
                                    ";
            // line 36
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 36, $this->source); })()), "invoiceNumber", [], "any", false, false, false, 36), "vars", [], "any", false, false, false, 36), "errors", [], "any", false, false, false, 36));
            foreach ($context['_seq'] as $context["_key"] => $context["error"]) {
                // line 37
                yield "                                        ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["error"], "message", [], "any", false, false, false, 37), "html", null, true);
                yield "
                                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['error'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 39
            yield "                                </div>
                            ";
        }
        // line 41
        yield "                        </div>
                        <div class=\"col-md-4\">
                            ";
        // line 43
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 43, $this->source); })()), "customerId", [], "any", false, false, false, 43), 'row', ["attr" => ["class" => "form-control"], "label_attr" => ["class" => "form-label"]]);
        // line 46
        yield "
                            ";
        // line 47
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 47, $this->source); })()), "customerId", [], "any", false, false, false, 47), "vars", [], "any", false, false, false, 47), "errors", [], "any", false, false, false, 47)) > 0)) {
            // line 48
            yield "                                <div class=\"invalid-feedback d-block\">
                                    ";
            // line 49
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 49, $this->source); })()), "customerId", [], "any", false, false, false, 49), "vars", [], "any", false, false, false, 49), "errors", [], "any", false, false, false, 49));
            foreach ($context['_seq'] as $context["_key"] => $context["error"]) {
                // line 50
                yield "                                        ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["error"], "message", [], "any", false, false, false, 50), "html", null, true);
                yield "
                                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['error'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 52
            yield "                                </div>
                            ";
        }
        // line 54
        yield "                        </div>
                    </div>

                    <hr class=\"my-4\">

                    <h4>Invoice Lines</h4>
                    <div id=\"invoice-lines\" data-prototype=\"";
        // line 60
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 60, $this->source); })()), "invoiceLines", [], "any", false, false, false, 60), "vars", [], "any", false, false, false, 60), "prototype", [], "any", false, false, false, 60), 'widget'), "html_attr");
        yield "\" data-index=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 60, $this->source); })()), "invoiceLines", [], "any", false, false, false, 60)), "html", null, true);
        yield "\">
                        ";
        // line 61
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 61, $this->source); })()), "invoiceLines", [], "any", false, false, false, 61));
        foreach ($context['_seq'] as $context["_key"] => $context["invoiceLine"]) {
            // line 62
            yield "                            <div class=\"invoice-line-item border rounded p-3 mb-3\">
                                <div class=\"row\">
                                    <div class=\"col-md-6\">
                                        ";
            // line 65
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, $context["invoiceLine"], "description", [], "any", false, false, false, 65), 'row', ["attr" => ["class" => "form-control"]]);
            // line 67
            yield "
                                    </div>
                                    <div class=\"col-md-2\">
                                        ";
            // line 70
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, $context["invoiceLine"], "quantity", [], "any", false, false, false, 70), 'row', ["attr" => ["class" => "form-control"]]);
            // line 72
            yield "
                                    </div>
                                    <div class=\"col-md-2\">
                                        ";
            // line 75
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, $context["invoiceLine"], "amount", [], "any", false, false, false, 75), 'row', ["attr" => ["class" => "form-control"]]);
            // line 77
            yield "
                                    </div>
                                    <div class=\"col-md-2\">
                                        ";
            // line 80
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, $context["invoiceLine"], "vatAmount", [], "any", false, false, false, 80), 'row', ["attr" => ["class" => "form-control"]]);
            // line 82
            yield "
                                    </div>
                                </div>
                                <div class=\"row mt-2\">
                                    <div class=\"col-md-6\">
                                        ";
            // line 87
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, $context["invoiceLine"], "totalWithVat", [], "any", false, false, false, 87), 'row', ["attr" => ["class" => "form-control"]]);
            // line 89
            yield "
                                    </div>
                                    <div class=\"col-md-6 text-end\">
                                        <button type=\"button\" class=\"btn btn-sm btn-outline-danger remove-line\">
                                            Remove Line
                                        </button>
                                    </div>
                                </div>
                            </div>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['invoiceLine'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 99
        yield "                    </div>

                    <div class=\"mb-3\">
                        <button type=\"button\" id=\"add-line\" class=\"btn btn-outline-secondary\">
                            <i class=\"bi bi-plus-circle\"></i> Add Invoice Line
                        </button>
                        <small class=\"text-muted ms-2\">Click to add more invoice lines</small>
                    </div>

                    <div class=\"d-flex justify-content-between\">
                        <a href=\"";
        // line 109
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_invoice_index");
        yield "\" class=\"btn btn-secondary\">
                            <i class=\"bi bi-arrow-left\"></i> Back to List
                        </a>
                        <button type=\"submit\" class=\"btn btn-primary\">
                            <i class=\"bi bi-check-circle\"></i> Create Invoice
                        </button>
                    </div>

                    ";
        // line 117
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 117, $this->source); })()), 'form_end');
        yield "
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('JavaScript loaded');
            
            const addLineButton = document.getElementById('add-line');
            const invoiceLinesContainer = document.getElementById('invoice-lines');
            
            if (!addLineButton || !invoiceLinesContainer) {
                console.error('Required elements not found');
                return;
            }
            
            let index = parseInt(invoiceLinesContainer.dataset.index) || 0;

            addLineButton.addEventListener('click', function() {
                console.log('Add line button clicked, index:', index);
                
                // Create a new invoice line item with the same structure as existing ones
                const newLineHtml = `
                    <div class=\"invoice-line-item border rounded p-3 mb-3\">
                        <div class=\"row\">
                            <div class=\"col-md-6\">
                                <label class=\"form-label required\">Description</label>
                                <textarea name=\"invoice[invoiceLines][\${index}][description]\" required=\"required\" class=\"form-control\" rows=\"3\"></textarea>
                            </div>
                            <div class=\"col-md-2\">
                                <label class=\"form-label required\">Quantity</label>
                                <input type=\"number\" name=\"invoice[invoiceLines][\${index}][quantity]\" required=\"required\" class=\"form-control\" min=\"1\">
                            </div>
                            <div class=\"col-md-2\">
                                <label class=\"form-label required\">Amount</label>
                                <input type=\"text\" name=\"invoice[invoiceLines][\${index}][amount]\" required=\"required\" class=\"form-control\">
                            </div>
                            <div class=\"col-md-2\">
                                <label class=\"form-label required\">VAT Amount</label>
                                <input type=\"text\" name=\"invoice[invoiceLines][\${index}][vatAmount]\" required=\"required\" class=\"form-control\">
                            </div>
                        </div>
                        <div class=\"row mt-2\">
                            <div class=\"col-md-6\">
                                <label class=\"form-label required\">Total with VAT</label>
                                <input type=\"text\" name=\"invoice[invoiceLines][\${index}][totalWithVat]\" required=\"required\" class=\"form-control\">
                            </div>
                            <div class=\"col-md-6 text-end\">
                                <button type=\"button\" class=\"btn btn-sm btn-outline-danger remove-line\">Remove Line</button>
                            </div>
                        </div>
                    </div>
                `;
                
                const div = document.createElement('div');
                div.innerHTML = newLineHtml.trim();
                const newLineElement = div.firstElementChild;
                
                // Add remove functionality to the new line
                const removeButton = newLineElement.querySelector('.remove-line');
                removeButton.addEventListener('click', function() {
                    console.log('Remove button clicked');
                    newLineElement.remove();
                });
                
                invoiceLinesContainer.appendChild(newLineElement);
                index++;
                console.log('New line added, next index:', index);
            });

            // Add remove functionality to existing lines
            document.querySelectorAll('.remove-line').forEach(function(button) {
                button.addEventListener('click', function() {
                    console.log('Remove existing line clicked');
                    this.closest('.invoice-line-item').remove();
                });
            });
            
            console.log('Event listeners attached');
        });
    </script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "invoice/new.html.twig";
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
        return array (  283 => 117,  272 => 109,  260 => 99,  245 => 89,  243 => 87,  236 => 82,  234 => 80,  229 => 77,  227 => 75,  222 => 72,  220 => 70,  215 => 67,  213 => 65,  208 => 62,  204 => 61,  198 => 60,  190 => 54,  186 => 52,  177 => 50,  173 => 49,  170 => 48,  168 => 47,  165 => 46,  163 => 43,  159 => 41,  155 => 39,  146 => 37,  142 => 36,  139 => 35,  137 => 34,  134 => 33,  132 => 30,  128 => 28,  124 => 26,  115 => 24,  111 => 23,  108 => 22,  106 => 21,  103 => 20,  101 => 17,  94 => 13,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}New Invoice - Invoice Management System{% endblock %}

{% block body %}
    <div class=\"row justify-content-center\">
        <div class=\"col-lg-10\">
            <div class=\"card\">
                <div class=\"card-header\">
                    <h2 class=\"mb-0\">Create New Invoice</h2>
                </div>
                <div class=\"card-body\">
                    {{ form_start(form, {'attr': {'class': 'needs-validation', 'novalidate': 'novalidate'}}) }}
                    
                    <div class=\"row\">
                        <div class=\"col-md-4\">
                            {{ form_row(form.invoiceDate, {
                                'attr': {'class': 'form-control'},
                                'label_attr': {'class': 'form-label'}
                            }) }}
                            {% if form.invoiceDate.vars.errors|length > 0 %}
                                <div class=\"invalid-feedback d-block\">
                                    {% for error in form.invoiceDate.vars.errors %}
                                        {{ error.message }}
                                    {% endfor %}
                                </div>
                            {% endif %}
                        </div>
                        <div class=\"col-md-4\">
                            {{ form_row(form.invoiceNumber, {
                                'attr': {'class': 'form-control'},
                                'label_attr': {'class': 'form-label'}
                            }) }}
                            {% if form.invoiceNumber.vars.errors|length > 0 %}
                                <div class=\"invalid-feedback d-block\">
                                    {% for error in form.invoiceNumber.vars.errors %}
                                        {{ error.message }}
                                    {% endfor %}
                                </div>
                            {% endif %}
                        </div>
                        <div class=\"col-md-4\">
                            {{ form_row(form.customerId, {
                                'attr': {'class': 'form-control'},
                                'label_attr': {'class': 'form-label'}
                            }) }}
                            {% if form.customerId.vars.errors|length > 0 %}
                                <div class=\"invalid-feedback d-block\">
                                    {% for error in form.customerId.vars.errors %}
                                        {{ error.message }}
                                    {% endfor %}
                                </div>
                            {% endif %}
                        </div>
                    </div>

                    <hr class=\"my-4\">

                    <h4>Invoice Lines</h4>
                    <div id=\"invoice-lines\" data-prototype=\"{{ form_widget(form.invoiceLines.vars.prototype)|e('html_attr') }}\" data-index=\"{{ form.invoiceLines|length }}\">
                        {% for invoiceLine in form.invoiceLines %}
                            <div class=\"invoice-line-item border rounded p-3 mb-3\">
                                <div class=\"row\">
                                    <div class=\"col-md-6\">
                                        {{ form_row(invoiceLine.description, {
                                            'attr': {'class': 'form-control'}
                                        }) }}
                                    </div>
                                    <div class=\"col-md-2\">
                                        {{ form_row(invoiceLine.quantity, {
                                            'attr': {'class': 'form-control'}
                                        }) }}
                                    </div>
                                    <div class=\"col-md-2\">
                                        {{ form_row(invoiceLine.amount, {
                                            'attr': {'class': 'form-control'}
                                        }) }}
                                    </div>
                                    <div class=\"col-md-2\">
                                        {{ form_row(invoiceLine.vatAmount, {
                                            'attr': {'class': 'form-control'}
                                        }) }}
                                    </div>
                                </div>
                                <div class=\"row mt-2\">
                                    <div class=\"col-md-6\">
                                        {{ form_row(invoiceLine.totalWithVat, {
                                            'attr': {'class': 'form-control'}
                                        }) }}
                                    </div>
                                    <div class=\"col-md-6 text-end\">
                                        <button type=\"button\" class=\"btn btn-sm btn-outline-danger remove-line\">
                                            Remove Line
                                        </button>
                                    </div>
                                </div>
                            </div>
                        {% endfor %}
                    </div>

                    <div class=\"mb-3\">
                        <button type=\"button\" id=\"add-line\" class=\"btn btn-outline-secondary\">
                            <i class=\"bi bi-plus-circle\"></i> Add Invoice Line
                        </button>
                        <small class=\"text-muted ms-2\">Click to add more invoice lines</small>
                    </div>

                    <div class=\"d-flex justify-content-between\">
                        <a href=\"{{ path('app_invoice_index') }}\" class=\"btn btn-secondary\">
                            <i class=\"bi bi-arrow-left\"></i> Back to List
                        </a>
                        <button type=\"submit\" class=\"btn btn-primary\">
                            <i class=\"bi bi-check-circle\"></i> Create Invoice
                        </button>
                    </div>

                    {{ form_end(form) }}
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('JavaScript loaded');
            
            const addLineButton = document.getElementById('add-line');
            const invoiceLinesContainer = document.getElementById('invoice-lines');
            
            if (!addLineButton || !invoiceLinesContainer) {
                console.error('Required elements not found');
                return;
            }
            
            let index = parseInt(invoiceLinesContainer.dataset.index) || 0;

            addLineButton.addEventListener('click', function() {
                console.log('Add line button clicked, index:', index);
                
                // Create a new invoice line item with the same structure as existing ones
                const newLineHtml = `
                    <div class=\"invoice-line-item border rounded p-3 mb-3\">
                        <div class=\"row\">
                            <div class=\"col-md-6\">
                                <label class=\"form-label required\">Description</label>
                                <textarea name=\"invoice[invoiceLines][\${index}][description]\" required=\"required\" class=\"form-control\" rows=\"3\"></textarea>
                            </div>
                            <div class=\"col-md-2\">
                                <label class=\"form-label required\">Quantity</label>
                                <input type=\"number\" name=\"invoice[invoiceLines][\${index}][quantity]\" required=\"required\" class=\"form-control\" min=\"1\">
                            </div>
                            <div class=\"col-md-2\">
                                <label class=\"form-label required\">Amount</label>
                                <input type=\"text\" name=\"invoice[invoiceLines][\${index}][amount]\" required=\"required\" class=\"form-control\">
                            </div>
                            <div class=\"col-md-2\">
                                <label class=\"form-label required\">VAT Amount</label>
                                <input type=\"text\" name=\"invoice[invoiceLines][\${index}][vatAmount]\" required=\"required\" class=\"form-control\">
                            </div>
                        </div>
                        <div class=\"row mt-2\">
                            <div class=\"col-md-6\">
                                <label class=\"form-label required\">Total with VAT</label>
                                <input type=\"text\" name=\"invoice[invoiceLines][\${index}][totalWithVat]\" required=\"required\" class=\"form-control\">
                            </div>
                            <div class=\"col-md-6 text-end\">
                                <button type=\"button\" class=\"btn btn-sm btn-outline-danger remove-line\">Remove Line</button>
                            </div>
                        </div>
                    </div>
                `;
                
                const div = document.createElement('div');
                div.innerHTML = newLineHtml.trim();
                const newLineElement = div.firstElementChild;
                
                // Add remove functionality to the new line
                const removeButton = newLineElement.querySelector('.remove-line');
                removeButton.addEventListener('click', function() {
                    console.log('Remove button clicked');
                    newLineElement.remove();
                });
                
                invoiceLinesContainer.appendChild(newLineElement);
                index++;
                console.log('New line added, next index:', index);
            });

            // Add remove functionality to existing lines
            document.querySelectorAll('.remove-line').forEach(function(button) {
                button.addEventListener('click', function() {
                    console.log('Remove existing line clicked');
                    this.closest('.invoice-line-item').remove();
                });
            });
            
            console.log('Event listeners attached');
        });
    </script>
{% endblock %}
", "invoice/new.html.twig", "/Users/ntwaliandrew/Documents/php/kritek-conding-test/templates/invoice/new.html.twig");
    }
}
